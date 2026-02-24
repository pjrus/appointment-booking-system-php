<?php
    $cost = $_POST["cost"];
    $email = $_POST["email"];
    $online_location=$_POST["online-location"];
    $offline_location=$_POST["offline-location"];
    
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    //in case an error is detected, report it. Report type is strict. 

    $conn = new mysqli("localhost", "root", "", "appointmentbook"); //it accesses the mySQL database through user credientials. 
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if (isset($_POST["appt_slot_interval"])){
        $appt_slot_interval = filter_var($_POST["appt_slot_interval"], FILTER_VALIDATE_INT);
        $stmt = $conn->prepare("UPDATE settings SET appt_slot_interval=? WHERE id = ?");
        $id = 1;

        if ($stmt) {
            $stmt->bind_param("ii", $appt_slot_interval,$id);
            $stmt->execute();
            $stmt->close();
        } else {
            die("Error preparing statement: " . $conn->error);
        }
        
    }

    //a prepared statement is made in order to prevent SQL injections. 

    $result = $conn->query("SELECT * FROM appt_duration_types;"); // Retrieve booked appointments
    while ($row = $result->fetch_assoc()){
        if (isset($_POST['duration'])) {
            $found = false;
            $id = $row['id'];
            $state = 0;
            $stmt = $conn->prepare("UPDATE appt_duration_types SET is_active=? WHERE id=$id");
            // $_POST['duration'] is now an array of selected values
            foreach ($_POST['duration'] as $selectedDuration) {
                if (intval($selectedDuration) == intval($row['duration_minutes'])) {
                    $state = 1;
                    $found = true;
                    break;
                }                            
            }

            if ($found == false){
                $state = 0;
            }

            $stmt->bind_param("i", $state);

            $stmt->execute(); //the prepared SQL statement is executed.   
            $stmt ->close();
        } 
    }
    

    // Ensure a row exists before updating
    $check_query = $conn->query("SELECT COUNT(*) AS count FROM settings WHERE id = 1");
    $row = $check_query->fetch_assoc();
    
    
    if ($row["count"] == 0) {
        $stmt = $conn->prepare("INSERT INTO settings (id, cost, email, online_location, offline_location) VALUES (1, ?, ?, ?, ?)");
    }
    else{
        $stmt = $conn->prepare("UPDATE settings SET cost=?, email=?, online_location=?, offline_location=? WHERE id=1");
    }
    $stmt->bind_param("isss", $cost, $email,$online_location, $offline_location); //the parameters are bound to these variables.
    $stmt->execute(); //the prepared SQL statement is executed.   


    // Execute the query and check success
    if ($stmt->execute()) {
        echo "All changes have been saved and updated.";
    } else {
        echo "Error updating settings: " . $stmt->error;
    }
    $stmt->close();
    
    if (isset($_POST["weekdays"])){
        $allowedDays = "";
        foreach($_POST["weekdays"] as $weekday){
            $allowedDays = $allowedDays . strval($weekday) . ",";
        }

        $allowedDays = rtrim($allowedDays, ",");
        $offline_location=$_POST["online-location"];

        $id = 1;
        $stmt = $conn->prepare("UPDATE settings SET days_of_week_allowed=? WHERE id=?");
        $stmt->bind_param("si",$allowedDays,$id);
        $stmt->execute();
        $conn->close();
    }

    $conn->close();
?>
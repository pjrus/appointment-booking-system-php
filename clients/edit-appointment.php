<?php
    $id = $_GET["id"];
    $successMessage = "";
    $errorMessage = "";

    $pat_id = null;
    $pat_email = "";
    $pat_gender = "";
    $pat_firstname = "";
    $pat_surname = "";
    $pat_phoneno = "";
    $message = "";

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli("localhost", "root", "", "appointmentbook");
    if ($conn->connect_error) {
        error_log("Database Connection Failed: " . $conn->connect_error);
        die("An error occurred. Please try again later.");
    }
    
    $stmt = $conn->prepare("
        SELECT pat_id, pat_email, pat_gender,pat_firstname, pat_surname, pat_phoneno,message FROM booked_appts natural join patient WHERE id=?
    ");

    $id = intval($id);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $appt_details = $result->fetch_assoc();
    $pat_id =  $appt_details["pat_id"];

    $stmt->close();
    $conn->close();

    if( $_SERVER['REQUEST_METHOD'] == 'POST' ){
        $pat_firstname =  $_POST["pat_firstname"];
        $pat_surname =  $_POST["pat_surname"];
        $pat_email = $_POST["pat_email"];
        $type = $_POST["type"];
        $pat_gender =  $_POST["pat_gender"];
        $pat_phoneno =  $_POST["pat_phoneno"];
        $message =  $_POST["message"];

        do{
            if ( empty($pat_firstname)||empty($pat_surname)||empty($pat_email)||empty($pat_gender)||empty($pat_phoneno)){
                $errorMessage = "A form value inputted is empty. Enter all details again!";
                break;
            }
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $conn = new mysqli("localhost", "root", "", "appointmentbook");
            if ($conn->connect_error) {
                error_log("Database Connection Failed: " . $conn->connect_error);
                die("An error occurred. Please try again later.");
            }
          
            $stmt = $conn->prepare("
                UPDATE patient 
                SET pat_firstname=?,pat_surname=?,pat_email=?,pat_gender=?, pat_phoneno=?
                WHERE pat_id=?
            ");
            $stmt->bind_param("sssssi", $pat_firstname,$pat_surname, $pat_email, $pat_gender, $pat_phoneno, $pat_id);
            $stmt->execute();
            $stmt->close();
            
            $stmt = $conn->prepare("
                UPDATE booked_appts
                SET message=?, type=?
                WHERE id=?
            ");
            $stmt->bind_param("ssi",$message, $type, $id);
            $stmt->execute();
            $successMessage = "Client has been updated correctly!";
            $stmt->close();
            $conn->close();
            header("location: appointment-data-management.php");


            exit;
        } while(false);
    }
    
?>

<!DOCTYPE html>
<!-- https://www.youtube.com/watch?v=Y9yE98etanU |  -->
<html>
    <head>
        <meta charset="UTF-8">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1"> 
        <title>Appointment Booking Form - Patients</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,500;1,300&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
        <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
        <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
        <link rel="stylesheet" href="../styles.css">  
    </head>
    <body onload="onload()" class="container-fluid d-flex flex-column gap-2 padding">
        <h2>Edit Appointment Details</h2>
        <form method="post" class="d-flex flex-column gap-2">
            <?php
                if ( !empty($errorMessage)){
                    echo "<div class='alert alert-warning' style='width: 32rem;'><strong>$errorMessage</strong></div>";
                }  
                if ( !empty($successMessage)){
                    echo "<div class='alert alert-success' style='width: 32rem;'><strong>" . $successMessage . "</strong></div>";
                }
            ?>
            <div class="d-flex flex-column gap-4">   
                <div class="item-container">
                    <label>Select Appointment Type: </label>
                    <select name="type" id="type" title="Select Type of Appointments" required>
                        <option value="online">Online (Google Meets) </option>  
                        <option value="offline">Offline</option>  
                    </select>
                </div>
                <div class="item-container">
                    <label for="gender">Gender: </label>
                    <select name="pat_gender" class="data-toggle=" id="gender" title="Select Gender" required>
                        <?php
                            $genders = ["Male", "Female", "Other"];
                            foreach ($genders as $gender) {
                                if (in_array($appt_details["pat_gender"],$genders) && $appt_details["pat_gender"] == $gender){
                                    echo '<option value="' . htmlspecialchars($gender) . '">' . htmlspecialchars($gender) . '</option>';
                                    break;
                                }
                            }
                            foreach ($genders as $gender) {
                                if (!(in_array($appt_details["pat_gender"],$genders) && $appt_details["pat_gender"] == $gender)){
                                    echo '<option value="' . htmlspecialchars($gender) . '">' . htmlspecialchars($gender) . '</option>';
                                }
                            }
                        ?>
                    </select>
                </div>
                <div class="item-container">
                    <label for="first-name">First Name: </label>
                    <input type="text" id="first-name" name="pat_firstname" value="<?php echo $appt_details['pat_firstname']?>" required>
                </div>
                <div class="item-container">
                    <label for="last-name">Last Name: </label>
                    <input type="text" id="last-name" name="pat_surname" value="<?php echo $appt_details['pat_surname']?>" required>
                </div>
            
                <div class="item-container">
                    <label for="email">Email: </label>
                    <input type="email" id="email" name="pat_email" value="<?php echo $appt_details['pat_email']?>"  required>
                </div>
                <div class="item-container">
                    <label for="email">Phone Number: </label>
                    <input type="mobile" id="phone" name="pat_phoneno" pattern="[0-9]{3}[0-9]{3}[0-9]{4}" required value="<?php echo $appt_details["pat_phoneno"]?>">
                </div>
                <h3>Health Information</h2>
                <div class="item-container">
                    <textarea id="message" name="message"><?php echo $appt_details["message"]?></textarea>
                </div>
                <div class="item-container">
                    <div></div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" id="submitBtn" class="btn btn-primary me-2">Submit</button>
                        <a class="btn btn-danger" href="appointment-data-management.php" role="button" style="border: 1px solid black;">Cancel</a>
                    </div>
                </div>

            </div>
        </form>
    </body>
</html>
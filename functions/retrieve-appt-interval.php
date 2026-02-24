<?php
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli("localhost", "root", "", "appointmentbook"); //it access the mySQL database. 

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $appt_slot_interval = null;
    $result = $conn->query("SELECT appt_slot_interval FROM settings WHERE id=1;"); //it retrieves a list of booked appointments from the SQL Table. 
    
    $row = $result->fetch_assoc();
    $appt_slot_interval=intval($row["appt_slot_interval"]);
    mysqli_close($conn);
?>
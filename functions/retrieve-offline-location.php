<?php
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli("localhost", "root", "", "appointmentbook"); //it access the mySQL database. 

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $result = $conn->query("SELECT `offline_location` FROM settings WHERE id=1;"); //it retrieves a list of booked appointments from the SQL Table. 
    
    $row = $result->fetch_assoc();
    $offlineLocation=$row["offline_location"];

    mysqli_close($conn);
?>
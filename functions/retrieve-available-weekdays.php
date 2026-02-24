<?php
    $id = 1;

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli("localhost", "root", "", "appointmentbook"); // Access the MySQL database

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT days_of_week_allowed FROM settings WHERE id=?");
    $stmt -> bind_param("i", $id);
    $stmt->execute();    
    $result = $stmt->get_result();    
    $row = $result->fetch_assoc();

    $availableDaysOfTheWeek = array_map('intval',explode(",",$row["days_of_week_allowed"]));

    $stmt->close();
    $conn ->close();
?>
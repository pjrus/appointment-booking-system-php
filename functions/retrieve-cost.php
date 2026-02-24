<?php
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    // Connect to database
    $conn = new mysqli("localhost", "root", "", "appointmentbook");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $cost = null;

    // Prepare and execute query
    $stmt = $conn->prepare("SELECT cost FROM settings WHERE id = ?");
    $id = 1;

    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($cost);
        $stmt->fetch();
        $stmt->close();
    } else {
        die("Error preparing statement: " . $conn->error);
    }

    $conn->close();

    // Ensure cost is not NULL
    if ($cost === NULL) {
        $cost = 0;
    }

    // Debugging output:
    return $cost;
?>
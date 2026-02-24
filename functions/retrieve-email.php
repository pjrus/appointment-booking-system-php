<?php
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    // Connect to database
    $conn = new mysqli("localhost", "root", "", "appointmentbook");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $email = null;

    // Prepare and execute query
    $stmt = $conn->prepare("SELECT email FROM settings WHERE id = ?");
    $id = 1;

    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($businessEmail);
        $stmt->fetch();
        $stmt->close();
    } else {
        die("Error preparing statement: " . $conn->error);
    }

    $conn->close();

    // Ensure cost is not NULL
    if ($businessEmail === NULL) {
        $cost = "";
    }

    // Debugging output:
    return $email;
?>
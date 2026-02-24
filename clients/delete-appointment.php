<?php
if (isset($_GET["id"])){
    $id = intval($_GET["id"]);

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli("localhost", "root", "", "appointmentbook");
    if ($conn->connect_error) {
        error_log("Database Connection Failed: " . $conn->connect_error);
        die("An error occurred. Please try again later.");
    }
    
    $stmt = $conn->prepare("
        DELETE FROM booked_appts WHERE id = ?
    ");
    
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("location: appointment-data-management.php");
    exit;
}

?>
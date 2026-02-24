<?php
function bookingDurationEnabled($booking_duration) {
    $conn = new mysqli("localhost", "root", "", "appointmentbook");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT * FROM appt_duration_types WHERE duration_minutes = ?");
    $stmt->bind_param("i", $booking_duration);
    $stmt->execute();
    $exists = false;
    $result = $stmt->get_result();

    // Check if any row exists
    while ($row = $result->fetch_assoc()) {
        if (intval($row["is_active"]) == 1){ 
            $exists = true;
            break;
        }
    }
    // Close resources
    $stmt->close();
    $conn->close();

    return $exists;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli("localhost", "root", "", "appointmentbook"); // Access the MySQL database

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM appt_duration_types ORDER BY duration_minutes;"); // Retrieve booked appointments

$booking_duration = []; // Initialize an array to store the data

while ($row = $result->fetch_assoc()) {
    $booking_duration[] = [
        "duration_minutes" => $row["duration_minutes"],
        "duration_label" => $row["duration_label"]
    ];
}

// Close the database connection
mysqli_close($conn);

?>

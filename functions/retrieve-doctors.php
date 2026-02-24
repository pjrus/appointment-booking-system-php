<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli("localhost", "root", "", "appointmentbook"); // Access the MySQL database

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM doctor;"); // Retrieve booked appointments

$doctors = []; // Initialize an array to store the data

while ($row = $result->fetch_assoc()) {
    $doctors[] = [
        "doc_id" => $row["doc_id"],
        "doc_title" => $row["doc_title"],
        "doc_fname" => $row["doc_fname"], 
        "doc_sname" => $row["doc_sname"], 
        "doc_email" => $row["doc_email"],
        "doc_address" => $row["doc_address"],
        "doc_specialisation" => $row["doc_specialisation"], 
        "doc_phoneno" => $row["doc_phoneno"]
    ];
}

// Close the database connection
mysqli_close($conn);

?>
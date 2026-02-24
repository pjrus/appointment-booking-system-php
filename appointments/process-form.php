<?php
session_start();

// Input validation & sanitization
$firstname = strtoupper($_POST["first-name"] ?? "Unknown");
$lastname = strtoupper($_POST["last-name"] ?? "Unknown");
$date = $_POST["dateSelected"] ?? "";
$start_time = $_POST["time"] ?? "";

if (!isset($_POST['dateSelected']) || empty($_POST['dateSelected'])) {
    die("Date parameter is missing.");
}


if (!isset($_POST['doctor']) || empty($_POST['doctor'])) {
    die("Doctor ID parameter is missing.");
}
$gender = $_POST["gender"] ?? "Not specified";
$email = filter_var($_POST["email"] ?? "", FILTER_SANITIZE_EMAIL);
$cost = is_numeric($_POST["cost"] ?? null) ? $_POST["cost"] : 0;
$doc_id = intval($_POST["doctor"]);
$phoneno = $_POST["phone"];
$duration = $_POST["duration"] ?? 30; // Default to 30 minutes
$message = $_POST["message"] ?? "No message provided";
$type = $_POST["type"] ?? "General";
$statement = ($duration >= 60) ? 1 : 0; // Binary flag for long appointments


// // Store session variables
$_SESSION["full-name"] = "$firstname $lastname";
$_SESSION["date"] = $date;
$_SESSION["cost"] = $cost;
$_SESSION["time"] = $start_time;
$_SESSION["email"] = $email;
$_SESSION["type"] = $type;

// Function to calculate the end time of an appointment
function calculateEndTime($start_time, $duration)
{
    $start = DateTime::createFromFormat('H:i', $start_time);
    $start->modify("+$duration minutes");
    return $start->format('H:i');
}

// Database connection
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli("localhost", "root", "", "appointmentbook");
if ($conn->connect_error) {
    error_log("Database Connection Failed: " . $conn->connect_error);
    die("An error occurred. Please try again later.");
}

// Calculate end time
$end_time = calculateEndTime($start_time, $duration);

// Check for overlapping appointments
// We query the database to guarantee that the practitioner's schedule isn't double-booked.
// This minimises scheduling conflicts and ensures a smooth workflow for the clinic.
$stmt = $conn->prepare("
    SELECT * FROM booked_appts 
    WHERE date = ? 
    AND (start_time < ? AND end_time > ?) 
    AND doc_id = ?
");
$stmt->bind_param("sssi", $date, $end_time, $start_time, $doc_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // If a conflict is recognised, halt execution and alert the user
    $conflicting_appointment = $result->fetch_assoc();
    $conflict_start = $conflicting_appointment['start_time'];
    $conflict_end = $conflicting_appointment['end_time'];
    die("Error: Your chosen time overlaps with an existing booking from $conflict_start to $conflict_end.");
}
$stmt->close();

// Insert the new patient record first, as the appointment requires a foreign key
$stmt = $conn->prepare(
    "INSERT INTO patient
    (pat_firstname,pat_surname,pat_gender,pat_email,pat_phoneno)
    VALUES (?,?,?,?,?)"
);
$stmt->bind_param("sssss", $firstname, $lastname, $gender, $email, $phoneno);
$stmt->execute();
$stmt->close();

// Retrieve the newly created patient's ID to associate with the booking
$stmt = $conn->prepare(
    "SELECT * FROM patient WHERE UPPER(pat_firstname) = UPPER(?) 
    AND UPPER(pat_surname) = UPPER(?) 
    AND UPPER(pat_gender) = UPPER(?) 
    AND UPPER(pat_email) = UPPER(?) 
    AND pat_phoneno = ?"
);
$stmt->bind_param("sssss", $firstname, $lastname, $gender, $email, $phoneno);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
$pat_id = $result["pat_id"];
$stmt->close();

// Finally, finalise the booking by inserting the appointment details
$stmt = $conn->prepare("
    INSERT INTO booked_appts 
    (pat_id, date, start_time, end_time, appointmentType, message, duration, cost, statement,doc_id) 
    VALUES (?,?,?,?,?,?,?,?,?,?)
");
$stmt->bind_param(
    "issssssssi",
    $pat_id,
    $date,
    $start_time,
    $end_time,
    $type,
    $message,
    $duration,
    $cost,
    $statement,
    $doc_id
);
$stmt->execute();
$stmt->close();

$stmt = $conn->prepare("
    SELECT * FROM doctor WHERE doc_id = ?
");
$stmt->bind_param("i", $doc_id);
$stmt->execute();
$result = $stmt->get_result();
$_SESSION["doctor"] = $result->fetch_assoc();


$conn->close();

// echo "Appointment is successfully booked.";

// // Generate calendar event

// // // Send email confirmation using PHPMailer
// // require "vendor/autoload.php";
// // use PHPMailer\PHPMailer\PHPMailer;
// // use PHPMailer\PHPMailer\Exception;

// // $mail = new PHPMailer(true);

// // try {
// //     $mail->isSMTP();
// //     $mail->SMTPAuth = true;
// //     $mail->Host = "smtp.gmail.com";
// //     $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
// //     $mail->Port = 587;
// //     $mail->isHTML(true);

// //     // Secure credentials (use environment variables or a secure storage)
// //     $mail->Username = getenv("SMTP_USER");
// //     $mail->Password = getenv("SMTP_PASS");

// //     $mail->setFrom("admin@example.com", "Clinic Name");
// //     $mail->addAddress($email, $firstname);
// //     $mail->Subject = "Appointment Confirmation - $firstname $lastname";

// //     $mail->Body = "
// //         Hi $firstname $lastname, 

// //         <p>Your appointment is booked for <b>$start_time</b> on <b>$date</b>. 
// //         The duration is <b>$duration minutes</b>.</p>

// //         <p><b>Location:</b> Online (Google Meets)</p>

// //         <p>Kind Regards,</p>
// //         <b>Clinic Name</b><br>
// //         <i>For support, visit <a href='https://example.com'>example.com</a></i>
// //     ";

// //     // Attach calendar event
// //     $mail->send();
// // } catch (Exception $e) {
// //     error_log("Email Error: {$mail->ErrorInfo}");
// // }

// // // Delete temporary calendar file
// // Redirect to confirmation page
header("Location: confirmation-page.php");
// 
?>
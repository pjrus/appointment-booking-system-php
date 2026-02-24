<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if accessing directly without session data
if (!isset($_SESSION["date"]) || !isset($_SESSION["time"])) {
    die("No appointment data found in session. Please book an appointment first.");
}

// Extract variables from session, providing fallbacks if necessary
$rawDate = $_SESSION["date"]; // Expected format: 'Y-m-d'
$rawTime = $_SESSION["time"]; // Expected format: 'H:i'
$durationMinutes = isset($_SESSION["duration"]) ? intval($_SESSION["duration"]) : 30; // Default to 30 mins
$clientName = isset($_SESSION["full-name"]) ? $_SESSION["full-name"] : 'Client';
$doctorArray = isset($_SESSION["doctor"]) ? $_SESSION["doctor"] : [];
$doctorName = isset($doctorArray['doc_title'])
    ? $doctorArray['doc_title'] . ' ' . $doctorArray['doc_fname'] . ' ' . $doctorArray['doc_sname']
    : 'Doctor';

// Format start time into standard iCal string: Ymd\THis
try {
    $startDateTime = new DateTime("$rawDate $rawTime");
} catch (Exception $e) {
    die("Error parsing session date/time.");
}

$dtstart = $startDateTime->format("Ymd\THis");

// Calculate end time
$endDateTime = clone $startDateTime;
$endDateTime->modify("+$durationMinutes minutes");
$dtend = $endDateTime->format("Ymd\THis");

// Generate metadata
$uid = uniqid(time() . '-', true) . "@appointmentbook.local";
$dtstamp = gmdate("Ymd\THis\Z"); // Current GMT time
$summary = "Appointment with $doctorName";
$description = "You have an appointment booked with $doctorName for $clientName.\nDate: $rawDate\nTime: $rawTime";

$icsContent = "BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Appointment Booking System//EN
CALSCALE:GREGORIAN
BEGIN:VEVENT
UID:$uid
DTSTAMP:$dtstamp
DTSTART:$dtstart
DTEND:$dtend
SUMMARY:$summary
DESCRIPTION:$description
END:VEVENT
END:VCALENDAR";

// Important: Remove leading/trailing whitespaces and ensure explicit CRLF where possible per RFC 5545
$icsContent = trim($icsContent);

// Set HTTP headers to force download
header('Content-Type: text/calendar; charset=utf-8');
header('Content-Disposition: attachment; filename="calendar-appointment-event.ics"');
header('Cache-Control: no-cache, must-revalidate'); // HTTP/1.1
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');   // Date in the past

// Output the generated ICS content directly
echo $icsContent;
exit;
?>
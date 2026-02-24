<?php
session_start();
require "../functions/retrieve-appt-interval.php";

if (!isset($_POST['doc_id']) || empty($_POST['doc_id'])) {
    die("Doctor ID parameter is missing.");
}

$date = str_replace("/", "-", $_POST['date']); // Normalize date format (e.g., 01/02/2025 -> 01-02-2025)
$doc_id = intval($_POST['doc_id']);

// Get duration from query (default to 30 minutes)
$duration = isset($_POST['duration']) && is_numeric($_POST['duration']) ? (int)$_POST['duration'] : 30;

$startTime  = new \DateTime('2010-01-01 09:00'); // Start time of the day
$endTime    = new \DateTime('2010-01-01 20:00'); // End time of the day
$timeArray  = [];  
$timesBooked = [];

// Generate all time slots
while ($startTime < $endTime) { // Do not include the end time as a valid slot
    $timeArray[] = $startTime->format('H:i');
    $startTime->add(new \DateInterval('PT'.$appt_slot_interval.'M'));
}

// Database connection
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$mysqli = new mysqli("localhost", "root", "", "appointmentbook");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Fetch booked slots
$stmt = $mysqli->prepare("SELECT start_time, end_time FROM booked_appts WHERE date = ? and doc_id=?");
$stmt->bind_param("si", $date, $doc_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $timesBooked[] = [
        'start' => $row["start_time"],
        'end'   => $row["end_time"],
    ];
}

$stmt->close();
$mysqli->close();

// Check if a slot is available
function isSlotAvailable($startTime, $duration, $bookedSlots) {
    // Convert start time to DateTime object
    $slotStartTime = new \DateTime($startTime);

    // Calculate slot end time
    $slotEndTime = (clone $slotStartTime)->add(new \DateInterval('PT' . $duration . 'M'));

    // Iterate over all booked slots
    foreach ($bookedSlots as $booked) {
        // Convert booked start and end times to DateTime objects
        $bookedStart = new \DateTime($booked['start']);
        $bookedEnd = new \DateTime($booked['end']);

        // Check for overlap
        if (
            ($slotStartTime >= $bookedStart && $slotStartTime < $bookedEnd) || // Slot starts during a booked appointment
            ($slotEndTime > $bookedStart && $slotEndTime <= $bookedEnd) ||    // Slot ends during a booked appointment
            ($slotStartTime <= $bookedStart && $slotEndTime > $bookedEnd)    // Slot completely overlaps a booked appointment
        ) {
            return false; // Slot is not available
        }
    }

    return true; // Slot is available
}

// Generate time slots and check availability
foreach ($timeArray as $i => $time) {
    $escapedTime = htmlspecialchars($time);
    $slotAvailable = isSlotAvailable($time, $duration, $timesBooked);

    if ($slotAvailable) {
        echo "<div><input type='radio' id='$i' value='$escapedTime' name='time' onclick='selectTimeSlot(this.id)' required> $escapedTime </div>";
    } else {
        echo "<div class='time-taken'><input type='radio' id='$i' value='$escapedTime' name='time' onclick='selectTimeSlot(this.id)' disabled> $escapedTime </div>";
    }
}

if (count($timeArray) == 0){
    echo "<p>Please select a date to see available time slots!</p>";
}
?>
<?php

    $cost = require "../functions/retrieve-cost.php"; // Store returned cost
    require "../functions/retrieve-email.php";
    require "../functions/retrieve-offline-location.php";
    require "../functions/retrieve-online-location.php"; 
    require "../functions/retrieve-booking-durations.php";
    require "../functions/retrieve-appt-interval.php";
    require "../functions/retrieve-available-weekdays.php";

?>
<!DOCTYPE html>
<!-- https://www.youtube.com/watch?v=Y9yE98etanU |  -->
<html>
    <head>
        <meta charset="UTF-8">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1"> 
        <title>Appointment Booking System: Settings Page</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <link rel="stylesheet" href="../styles.css">  
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,500;1,300&display=swap" rel="stylesheet">
    </head>
    <style>
        .item-container{
            display: grid;
            grid-template-columns: 24rem 24rem;
        }

      
    </style>
    <script></script>
    <body class="container-fluid d-flex flex-column justify-content-start">
        <h1>Settings Page</h1>
        <form action="settings-update.php" method="POST" class="d-flex flex-column gap-4">
            <div class="item-container"> 
                <label for="cost">Enter Appointment Cost</label>
                <input type="text" id="cost" name="cost" value="<?php echo isset($cost) ? htmlspecialchars($cost, ENT_QUOTES, 'UTF-8') : ''; ?>" required>
            </div>
            <div class="item-container">
                <label for="cost">Enter Appointment Slot Interval (Gap between selectable slots)</label>
                <input type="text" id="appt_slot_interval" name="appt_slot_interval" value="<?php echo $appt_slot_interval?>" required>

            </div>
            <div class="item-container"> 
                <label for="email"> Enter Business Email</label>
                <input type="email" id="email" name="email" value=<?php echo "$businessEmail" ?>> 
            </div>
            <div class="item-container">
                <p>Select multiple days of the week:</p>
                <div class="d-flex flex-column">
                    <?php
                        $weekdays = [
                            1 => "Monday",
                            2 => "Tuesday",
                            3 => "Wednesday",
                            4 => "Thursday",
                            5 => "Friday",
                            6 => "Saturday",
                            7 => "Sunday"
                        ];

                        foreach ($weekdays as $value => $day) {
                            if (in_array($value, $availableDaysOfTheWeek)){
                                echo "<div><label><input type='checkbox' name='weekdays[]' value='$value' checked> $day</label></div>\n";
                            }
                            else{
                                echo "<div><label><input type='checkbox' name='weekdays[]' value='$value'> $day</label></div>\n";
                            }
                        }
                    ?>                
                </div>
            </div>
            <div class="item-container"> 
                <div style="display: flex; flex-direction: column; align-items: flex-start;">Booking Durations allowed:</div>
                <div>
                    <ul style="margin-block-start: 0em;margin-block-end: 0em;padding-inline-start: 0em;">
                        <?php
                            // Ensure the array is not empty before looping
                            if (!empty($booking_duration)) {
                                $i = 1; // Initialize $i to create unique IDs
                                foreach ($booking_duration as $duration) {
                                    $duration_minutes = strval($duration["duration_minutes"]);
                                    $duration_name = $duration["duration_label"]; // Corrected variable name

                                    if (bookingDurationEnabled($duration_minutes)){
                                        echo "
                                        <div>
                                            <input type='checkbox' id='time-$i' value='$duration_minutes' name='duration[]' checked> 
                                            <label for='time-$i'>$duration_name ($duration_minutes minutes)</label>
                                        </div>";
                                        $i++; // Increment $i for unique IDs
                                    }

                                    else{
                                        echo "
                                        <div>
                                            <input type='checkbox' id='time-$i' value='$duration_minutes' name='duration[]'> 
                                            <label for='time-$i'>$duration_name ($duration_minutes minutes)</label>
                                        </div>";
                                        $i++; // Increment $i for unique IDs
                                    }
                                }
                            } else {
                                echo "<p>No durations found.</p>";
                            }
                        ?>
                    </ul>
                </div>
            </div>
            <div class="item-container">
                <label for="online-location"> Enter Location Details for Online Appointments</label>
                <input type="text" id="online-location" name="online-location" value="<?php echo $onlineLocation?>">
            </div>
            <div class="item-container">
                <label for="offline-location"> Enter Location Details for Offline Appointments</label>
                <input type="text" id="offline-location" name="offline-location" value="<?php echo $offlineLocation?>">
            </div>

            <div class="item-container">
                <div></div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary btn-primary-outline">Change Settings</button>
                </div>
            </div>
        </form>
    </body>
</html>

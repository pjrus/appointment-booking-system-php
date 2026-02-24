<?php
session_start();
?>
<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clinic Name Appointment System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Text:wght@100..900&amp;family=Open+Sans:ital,wght@0,300..800;1,300..800&amp;display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&amp;display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <link rel="stylesheet" href="home.css">
</head>

<body class="padding">
    <div>
        <h1>Appointment Booking System Navigation Page</h1>
    </div>
    <br>


    <div class="info-grid">
        <div>Appointment Booking Page</div>
        <div><a href="appointments/appointment-booking-form.php"><button type="button" onclick="">Go here!</button></a>
        </div>
    </div>

    <div class="info-grid">
        <div>Appointment Data Management Settings</div>
        <div><a href="clients/appointment-data-management.php"><button type="button" onclick="">Go here!</button></a>
        </div>
    </div>

    <div class="info-grid">
        <div>Doctor Management Settings</div>
        <div><a href="doctors/doctor-management-page.php"><button type="button" onclick="">Go here!</button></a></div>
    </div>

    <div class="info-grid">
        <div>Overall System Settings</div>
        <div><a href="settings/settings-form.php"><button type="button" onclick="">Go here!</button></a></div>
    </div>

</body>

</html>
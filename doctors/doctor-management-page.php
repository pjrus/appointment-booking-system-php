<?php
session_start();
require "../functions/retrieve-doctors.php";
?>

<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Appointment Booking System: Doctor Database Administration Page</title>
    <link rel="stylesheet" href="../styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,500;1,300&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <style>
        body {
            font-family: 'Open Sans', sans-serif;
        }

        h1 {
            font-weight: bold;
        }

        table,
        th,
        td {
            border: 1px solid black;
            font-weight: normal;
        }

        .highlight {
            color: red;
        }
    </style>
    <script>
        function editDoctor(doctorID) {
            // Initialise an AJAX request to securely pass the doctor's ID to the session
            const xhttp = new XMLHttpRequest();
            xhttp.open("POST", "store-doctor-session.php", true);
            xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            xhttp.onload = function () {
                if (xhttp.status === 200) {
                    // Redirect to edit-doctor.php once the ID is successfully stored
                    window.location.href = "edit-doctor.php";
                } else {
                    console.error("Error: " + xhttp.statusText);
                }
            };

            xhttp.onerror = function () {
                console.error("Request failed");
            };

            // Send the ID, ensuring it is properly URL encoded to prevent issues
            xhttp.send("doc_id=" + encodeURIComponent(doctorID));
        }

        function deleteDoctor(doctorID) {
            // Initialise an AJAX request for the deletion workflow
            const xhttp = new XMLHttpRequest();
            xhttp.open("POST", "store-doctor-session.php", true);
            xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            xhttp.onload = function () {
                if (xhttp.status === 200) {
                    // Redirect to the deletion confirmation page after processing
                    window.location.href = "delete-doctor.php";
                } else {
                    console.error("Error: " + xhttp.statusText);
                }
            };

            xhttp.onerror = function () {
                console.error("Request failed");
            };

            xhttp.send("doc_id=" + encodeURIComponent(doctorID));
        }
    </script>
</head>

<body class="container-fluid d-flex flex-column gap-1">
    <div>
        <h1>Doctor Information Management Page</h1>
    </div>
    <div class="d-flex flex-column gap-2">
        <div class="d-flex justify-content-start w-100"><a class="btn btn-primary" href="new-doctor.php"> New Doctor</a>
        </div>
        <div class="w-100">
            <?php
            // Dynamically generate the table headers
            echo "<table id='data-table' class='table'>";
            echo "<tr>
                        <th>Doctor ID</th>
                        <th>Doctor Title</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Doctor Email</th>
                        <th>Doctor Address</th>
                        <th>Doctor Specialisation</th>
                        <th>Doctor Phone No</th>
                        <th>Actions</th>
                        </tr>";

            // Iterate through the array of doctors retrieved from the database
            // Ensure we sanitise output to prevent XSS vulnerabilities
            // source: https://www.youtube.com/watch?v=NqP0-UkIQS4
            foreach ($doctors as $doctor) {
                echo "<tr>";
                foreach ($doctor as $x_value) {
                    echo "<td>" . (!empty($x_value) ? htmlspecialchars($x_value) : "Empty field") . "</td>";
                }
                // Render action buttons associated with each specific practitioner's ID
                echo "<td>" . "<a class='btn btn-primary btn-sm' onclick='editDoctor(" . $doctor['doc_id'] . ")'>Edit</a>
                         <a class='btn btn-danger btn-sm' onclick='deleteDoctor(" . $doctor['doc_id'] . ")'>Delete</button> </td>";
                echo "</tr>";
            }
            echo "</table>"
                ?>
        </div>
    </div>
</body>

</html>
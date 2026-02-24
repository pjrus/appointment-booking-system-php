<?php 

    //https://stackoverflow.com/questions/12819377/php-session-doesnt-work - reference
    session_start();

    require "../functions/retrieve-cost.php";
    require "../functions/retrieve-booking-durations.php";
    require "../functions/retrieve-available-weekdays.php";
    require "../functions/retrieve-appt-interval.php";
    require "../functions/retrieve-doctors.php";
?>


<!DOCTYPE html>
<!-- https://www.youtube.com/watch?v=Y9yE98etanU |  -->
<html>
    <head>
        <meta charset="UTF-8">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1"> 
        <title>Appointment Booking Form - Patients</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,500;1,300&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
        <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
        <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
        <link rel="stylesheet" href="../styles.css">  
        <script> 
            <?php
                // Convert PHP array to JavaScript array
                echo "var allowedDays = " . json_encode($availableDaysOfTheWeek).";\n";
            ?>
            function onload(){
                calendarReload();
            }

            function isAvailable(date) {
                return allowedDays.includes(date.getDay());
            }

            function findFirstAvailable() {
                let date = new Date(); 
                while (!isAvailable(date)) {
                    date.setDate(date.getDate() + 1); 
                }
                return date;
            }
            function calendarReload(){
                const date = new Date();
                $(function() {
                    $('#datepicker').datepicker({   
                        beforeShowDay: function (d) {
                            var day = d.getDay();
                            if (allowedDays.includes(day)) {
                                return [true, "av", 'Available'];
                            } else {
                                return [false, "notav", 'Not Available'];
                            }
                        },
                        onSelect: function(dateText){
                            $('#dateSelected').datepicker("setDate", $(this).datepicker("getDate"));
                            var select = document.getElementById("dateSelected");
                            dateSelect(select.value);
                        }, 
                        maxDate: "+3m", 
                        minDate: "0", 
                        gotoCurrent: true,
                    });
                    $("#dateSelected").datepicker({ 
                        dateFormat: "yy-mm-dd" 
                    });
                    $("#datepicker").datepicker("setDate", firstAvailable);
                    $("#dateSelected").datepicker("setDate", firstAvailable);
                });


                $(function () {
                    $('.tooltip').tooltip({animation: false, placement: "top"});
                });

                let firstAvailable = findFirstAvailable();
                let currentDay= String(firstAvailable.getDate()).padStart(2, '0');
                let currentMonth = String(firstAvailable.getMonth()+1).padStart(2,"0");
                let currentYear = firstAvailable.getFullYear();
                let currentDate = `${currentYear}-${currentMonth}-${currentDay}`;
                document.getElementById("dateSelected").value=currentDate;

                dateSelect(currentDate);
            }
            function dateSelect(str) {
                if (str == "") {
                    document.getElementById("timeList").innerHTML = "";
                    return;
                } else {
                    var xmlhttp = new XMLHttpRequest();
                    xmlhttp.open("POST","appointment-time-slots-generator.php");
                    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                    xmlhttp.onload = function() {
                        document.getElementById("timeList").innerHTML = this.responseText;
                    }
                    xmlhttp.send("date="+str+"&doc_id="+document.getElementById("doctor").value);
                }
            }

            function costFind(value){
                let duration = parseInt(value);
                let costPerHour = <?php 
                                    echo $cost;
                                ?>; 
                let costofAppointment = (duration/60)*costPerHour;

                if (value != ""){
                    document.getElementById("costOfAppointments").innerHTML = `
                    <input type="text" id="cost" name="cost" value="${costofAppointment}" required hidden>
                    <h3>Total Appointment Costs</h3>
                    Appointment Cost = $${costofAppointment}
                    `;
                    console.log(costofAppointment);
                    console.log(document.getElementById("cost"))
                }
                else{
                    document.getElementById("costOfAppointments").innerHTML = "";
                }
            }

            function selectTimeSlot(durationID){
                selectedApptDuration = document.getElementById("duration").value;
                
                var x = document.getElementById("duration");
                var timestep = <?php echo $appt_slot_interval?>;
                var unavailableCount = 0;
                var duration = 0;
                var i;
                let cannotCount = false;
            
                for (i = 0; i < x.length; i++) {
                    duration = parseInt(x.options[i].value);
                    unavailable = false;
                    k = parseInt(durationID)
                    for (j=1; j<Math.ceil(duration/timestep);j++){
                        k++;
                        k = k.toString();
                        if (document.getElementById(k) == null){
                            cannotCount = true;
                            break;
                        }
                        if (document.getElementById(k).disabled==true){
                            x.options[i].disabled = true;
                            unavailable = true;
                            break;
                        }
                    }
                    if (cannotCount){
                        break;
                    }
                    if (unavailable){
                        unavailableCount+=1;
                    }
                }

                if (unavailableCount == x.length){
                    document.getElementById("duration").disabled=true;
                    document.getElementById("submitBtn").disabled = true;
                    
                }
                else{
                    document.getElementById("duration").disabled=false;
                    document.getElementById("submitBtn").disabled = false;
                    costFind(document.getElementById("duration").value); //this line is causing errors at times
                }
            }

           
        </script>
    </head>
    <body onload="onload()" class="container-fluid d-flex flex-column gap-2 padding">
        <h2>Appointment Booking System - Client Side    </h2>
        <form action="process-form.php" method="post" class="d-flex flex-column gap-2">
            <div class="item-container"> 
                <label>Select Doctor: </label>
                <?php

                // Ensure the array is not empty before looping
                if (!empty($doctors)) {
                    echo "<select name='doctor' id='doctor' onchange='calendarReload()' title'Please select doctors first'>";
                    $i = 1; // Initialize $i to create unique IDs
                    foreach ($doctors as $doctor) {
                        $doc_id = strval($doctor["doc_id"]);
                        $doc_title = $doctor["doc_title"];
                        $doc_fname = $doctor["doc_fname"];
                        $doc_lname = $doctor["doc_sname"];

                        echo "<option value='$doc_id'>$doc_title $doc_fname $doc_lname</option> ";
                        $i++; // Increment $i for unique IDs
                    }
                    echo "</select>";
                } else {
                    echo "<p>No doctors were found.</p>";
                }

                ?>
              
                </select>
            </div>
            <div id="datepicker" name="date_picker"></div>
            <input type="text" id="dateSelected" name="dateSelected" readonly hidden required></input>   
            <h2 for="timeList">Times List: </h2>
            <div class="d-flex flex-column gap-4">   
                <div name="time" id="timeList"></div>
                <div class="item-container">
                    <label>Select Appointment Duration: </label>
                    <select name="duration" id="duration" onchange="costFind(this.value)" title="Please select times first" value="" required disabled>
                        <?php
                        // Ensure the array is not empty before looping
                            if (!empty($booking_duration)) {
                                $i = 1; // Initialize $i to create unique IDs
                                foreach ($booking_duration as $duration) {
                                    $duration_minutes = strval($duration["duration_minutes"]);
                                    $duration_name = $duration["duration_label"]; // Corrected variable name
                                    if (bookingDurationEnabled($duration_minutes)){
                                        echo "<option value='$duration_minutes'>$duration_minutes mins</option> ";
                                        $i++; // Increment $i for unique IDs
                                    }
                                }
                            } else {
                                echo "<p>No durations found.</p>";
                            }
                        ?>

                    </select>
                </div>
                <div class="item-container">
                    <label>Select Appointment Type: </label>
                    <select name="type" id="type" title="Select Type of Appointments" required>
                        <option value="online">Online (Google Meets) </option>  
                        <option value="offline">Offline</option>  
                    </select>
                </div>
                <div class="item-container">
                    <label for="gender">Gender: </label>
                    <select name="gender" class="data-toggle=" id="gender" title="Select Gender" required>
                        <option value="Male">Male</option> 
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="item-container">
                    <label for="first-name">First Name: </label>
                    <input type="text" id="first-name" name="first-name" required>
                </div>
                <div class="item-container">
                    <label for="last-name">Last Name: </label>
                    <input type="text" id="last-name" name="last-name" required>
                </div>
            
                <div class="item-container">
                    <label for="email">Email: </label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="item-container">
                    <label for="phone">Phone Number: </label>
                    <input type="mobile" id="phone" name="phone" pattern="[0-9]{3}[0-9]{3}[0-9]{4}" required>
                </div>
                <h3>Health Information</h2>
                <div class="item-container">
                    <textarea id="message" name="message"></textarea>
                </div>
                <div id="costOfAppointments">
                </div>
                <div class="item-container">
                    <div></div>
                    <div class="d-flex justify-content-end"><button type="submit" id="submitBtn" class="btn btn-primary">Book Appointment</button></div>
                </div>

            </div>
        </form>
    </body>
</html>
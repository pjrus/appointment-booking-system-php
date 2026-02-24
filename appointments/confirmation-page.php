<!DOCTYPE html>
<html>
    <head>
        <title>Confirmation Page</title>
        <link rel="stylesheet" href="../styles.css">  
    </head>

    <?php
        session_start();
        require "../functions/retrieve-email.php"
    ?>
    <body>
        <h2>Confirmation Page</h2>
        <p>Congratulations <?php echo $_SESSION["full-name"]?>! Your appointment is confirmed.</p>
        <br>
        <h3>Appointment Details</h3>
        <p>Practitioner Selected: <b><?php echo $_SESSION["doctor"]['doc_title'] . ". ". $_SESSION["doctor"]['doc_fname'] ." " . $_SESSION["doctor"]['doc_sname']?></b></p>
        <p>Type of Appointment:          
            <b> 
                <?php 
                    if ($_SESSION["type"] == "online"){
                        require "../functions/retrieve-online-location.php";
                        echo $onlineLocation;
                    }
                    if ($_SESSION["type"] == "offline"){
                        require "../functions/retrieve-offline-location.php";
                        echo $offlineLocation;
                    }
                ?> 
            </b>
        </p>
        <p>Date of Appointment: <b><?php echo $_SESSION["date"] ?></b></p>
        <p>Time of Appointment: <b><?php echo $_SESSION["time"] ?> </b></p>
        <p>Cost of Appointment: <b>$<?php echo $_SESSION["cost"] ?></b></p>
        <br>
        <br>
        <p>All appointment details have been sent to <b><?php echo $_SESSION["email"]?></b></p>
        <br>
        <p>To contact us, please email us at <a href="mailto:<?php echo$businessEmail?>"><?php echo $businessEmail ?> </a> </p>
    </body>
    
</html>
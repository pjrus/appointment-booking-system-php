<?php
    $title = "";
    $fname = "";
    $sname = "";
    $email = "";
    $specialisation = "";
    $address = "";
    $phoneno = "";

    $errorMessage = "";
    $successMessage = "";

    if( $_SERVER['REQUEST_METHOD'] == 'POST' ){
        $title = $_POST["doc-title"];
        $fname = $_POST["doc-fname"];
        $sname =  $_POST["doc-sname"];
        $email = $_POST["doc-email"];
        $specialisation =  $_POST["doc-specialisation"];
        $phoneno = $_POST["doc-phoneno"];

        do{
            if ( empty($title)||empty($fname)||empty($sname)||empty($specialisation)||empty($phoneno)||empty($email)){
                $errorMessage = "A form value inputted is empty. Enter all details again!";
                break;
            }
            
            // Database connection
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $conn = new mysqli("localhost", "root", "", "appointmentbook");
            if ($conn->connect_error) {
                error_log("Database Connection Failed: " . $conn->connect_error);
                die("An error occurred. Please try again later.");
            }
            
            $stmt = $conn->prepare("
                INSERT INTO doctor 
                (doc_title,doc_fname,doc_sname,doc_email,doc_address,doc_specialisation,doc_phoneno) 
                VALUES (?, ?, ?, ?, ?,?, ?)
            ");

            $stmt->bind_param("sssssss", $title, $fname, $sname, $email, $address, $specialisation, $phoneno);
            $stmt->execute();
            $successMessage = "Client has been added correctly!";
            $stmt->close();

            header("location: doctor-management-page.php");
            exit;
        } while (false);
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1"> 
        <title>Appointment Booking System: Enter New Doctor</title>
        <link rel="stylesheet" href="../styles.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,500;1,300&display=swap" rel="stylesheet">
    </head>

    <body class="container-fluid my-2">
        <h1>Settings Page</h1>
        <?php
            if ( !empty($errorMessage)){
                echo "<div><strong>$errorMessage</strong></div>";
            }
        ?>
        <form method="POST" class="v-flex-container">
            <div class="item-container"> 
                <label for="name">Enter Doctor Title</label>
                <input type="text" name="doc-title" value="" required>
            </div>
            <div class="item-container"> 
                <label for="name">Enter Doctor First Name</label>
                <input type="text" name="doc-fname" value="" required>
            </div>
            <div class="item-container"> 
                <label for="name">Enter Doctor's Surname</label>
                <input type="text" name="doc-sname" value="" required>
            </div>

            <div class="item-container"> 
                <label for="name">Enter Doctor's Email</label>
                <input type="email" name="doc-email" value="" required>
            </div>

            <div class="item-container"> 
                <label for="name">Enter Doctor's Specialisation</label>
                <input type="text" name="doc-specialisation" value="" required>
            </div>

            <div class="item-container"> 
                <label for="name">Enter Doctor's Address</label>
                <input type="text" name="doc-address" value="" required>
            </div>
            <div class="item-container"> 
                <label for="name">Enter Phone Number</label>
                <input type="tel" name="doc-phoneno" value="" required>
            </div>
            <div class="item-container">
                <div></div> 
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary me-2">Submit</button>
                    <a class="btn btn-outline-primary" href="doctors-information.php" role="button" style="border: 1px solid black;">Cancel</a>
                </div>
            </div>




            <?php
                if ( !empty($successMessage)){
                    echo "<div><strong>" . $successMessage . "</strong></div>";
                }
            ?>
        </form>
    </body>
</html>
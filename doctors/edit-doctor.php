
<?php
    session_start();
    if (isset($_SESSION["doc_id"])) {
        $id = $_SESSION["doc_id"];
        // Now you can use $doctorID safely
    } else {
        $id = null;
        echo "Doctor ID not found in session.";
    }
    $successMessage = "";
    $errorMessage = "";
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli("localhost", "root", "", "appointmentbook");
    if ($conn->connect_error) {
        error_log("Database Connection Failed: " . $conn->connect_error);
        die("An error occurred. Please try again later.");
    }
    
    $stmt = $conn->prepare("
        SELECT doc_title,doc_fname,doc_sname,doc_address, doc_email, doc_specialisation,doc_phoneno FROM doctor WHERE doc_id=?
    ");

    $id = intval($id);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $doc_details = $result->fetch_assoc();

    $stmt->close();
    $conn->close();

    if( $_SERVER['REQUEST_METHOD'] == 'POST' ){
        $title = $_POST["doc-title"];
        $fname = $_POST["doc-fname"];
        $sname =  $_POST["doc-sname"];
        $specialisation =  $_POST["doc-specialisation"];
        $phoneno = $_POST["doc-phoneno"];
        $email = $_POST["doc-email"];
        $address = $_POST["doc-address"];

        do{
            if ( empty($title)||empty($fname)||empty($sname)||empty($specialisation)||empty($phoneno)){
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
                UPDATE doctor 
                SET doc_title=?,doc_fname=?,doc_sname=?,doc_email=?, doc_address=?, doc_specialisation=?,doc_phoneno=?
                WHERE doc_id=?  
            ");
            $stmt->bind_param("sssssssi", $title, $fname, $sname, $email, $address, $specialisation, $phoneno, $id);
            $stmt->execute();
            $successMessage = "Client has been updated correctly!";
            $stmt->close();
            $conn->close();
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
        <title>Appointment Booking System: Edit Doctor Entry</title>
        <link rel="stylesheet" href="../styles.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,500;1,300&display=swap" rel="stylesheet">
    </head>

    <body class="container-fluid my-2">
        <h1>Doctor Entry Editing Page</h1>

        <form method="POST" class="v-flex-container">
            <input type = "hidden" value = "text<?php echo $id?>">
            <?php
                if ( !empty($errorMessage)){
                    echo "<div class='alert alert-warning'><strong>$errorMessage</strong></div>";
                }  
                if ( !empty($successMessage)){
                    echo "<div class='alert alert-success'><strong>" . $successMessage . "</strong></div>";
                }
            ?>
            <div class="item-container"> 
                <label for="name">Enter Doctor Title</label>
                <input type="text" name="doc-title" value="<?php echo $doc_details["doc_title"]?>" required>
            </div>
            <div class="item-container"> 
                <label for="name">Enter Doctor First Name</label>
                <input type="text" name="doc-fname" value="<?php echo $doc_details["doc_fname"]?>" required>
            </div>
            <div class="item-container"> 
                <label for="name">Enter Doctor's Surname</label>
                <input type="text" name="doc-sname" value="<?php echo  $doc_details["doc_sname"]?>"required>
            </div>
            <div class="item-container"> 
                <label for="name">Enter Doctor's Email</label>
                <input type="email" name="doc-email" value="<?php echo  $doc_details["doc_email"]?>"required>
            </div>
            <div class="item-container"> 
                <label for="name">Enter Doctor's Address</label>
                <input type="text" name="doc-address" value="<?php echo  $doc_details["doc_address"]?>"required>
            </div>
            <div class="item-container"> 
                <label for="name">Enter Doctor's Specialisation</label>
                <input type="text" name="doc-specialisation" value="<?php echo $doc_details["doc_specialisation"]?>" required>
            </div>
            <div class="item-container"> 
                <label for="name">Enter Phone Number</label>
                <input type="tel" name="doc-phoneno" value="<?php echo $doc_details["doc_phoneno"]?>" required>
            </div>
            <div class="item-container">
                <div></div>
                <div class="d-flex justify-content-end">
                    <div>
                        <button type="submit" class="btn btn-primary me-2 d-flex align-items-center justify-content-center text-center">Submit</button>
                    </div>
                    <div>
                        <a class="btn btn-outline-primary d-flex align-items-center justify-content-center text-center" href="appointment-data-management.php" role="button" style="border: 1px solid black;">Cancel</a>
                    </div>
                </div>  
            </div>


        </form>
    </body>
</html>
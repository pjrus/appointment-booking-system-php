<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["doc_id"])) {
    $_SESSION["doc_id"] = $_POST["doc_id"];
    echo "Doctor ID stored in session.";
} else {
    echo "Invalid request.";
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Appointment Lists - Client Side</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,500;1,300&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="../styles.css">

    <style>
        body {
            font-family: 'Open Sans', sans-serif;
        }
        h1 {
            font-weight: bold;
        }

        table{
            display: block;
            overflow-x: auto;
            overflow-y: auto;
            white-space: nowrap;
        }
        table, th, td {
            border: 1px solid black;
            
            font-weight: normal;
        }
        
        .highlight {
            color: red;
        }
    </style>

    <script>
        function searchQueryResult() {
            let myTable = document.getElementById("data-table");
            let searchResult = document.getElementById("search-result");
            let searchQuery = document.getElementById("search-query").value.trim().toLowerCase();
            let found = false;
            searchResult.innerHTML = "";

            let rows = myTable.getElementsByTagName("tr");

            document.getElementById("reset-btn").style.display = "inline";

            for (let i = 1; i < rows.length; i++) {
                let objCells = rows[i].cells;
                let rowMatch = false;

                for (let j = 0; j < objCells.length; j++) {
                    let columnValue = objCells[j].innerText.trim().toLowerCase();

                    if (columnValue.includes(searchQuery) && searchQuery !== "") {
                        found = true;
                        searchResult.innerHTML += `Search query '${searchQuery}' found at row ${i + 1}, column ${j + 1}<br>`;
                        objCells[j].classList.add("highlight");
                        rowMatch = true;
                    } else {
                        objCells[j].classList.remove("highlight");
                    }
                }
                rows[i].style.display = rowMatch ? "" : "none";
            }

            if (!found) {
                searchResult.innerHTML = `Search query '${searchQuery}' was not found within the table.`;
            }
        }

        function resetTable() {
            let myTable = document.getElementById("data-table");
            let rows = myTable.getElementsByTagName("tr");

            for (let i = 1; i < rows.length; i++) {
                rows[i].style.display = "";
                let objCells = rows[i].cells;
                for (let j = 0; j < objCells.length; j++) {
                    objCells[j].classList.remove("highlight");
                }
            }

            document.getElementById("search-result").innerHTML = "";
            document.getElementById("search-query").value = "";
            document.getElementById("reset-btn").style.display = "none";
        }
    </script>
</head>
<body class="container-fluid">
    <h1>Appointment Administration System</h1>
    <div class="d-flex flex-column gap-2">
        <div class="d-flex gap-2">
            <a class="btn btn-primary" href="add-appointment.php"> Insert New Appointment </a>
            <input id="search-query" value=""> 
            <button type="button" onclick="searchQueryResult()">Search</button>
            <button type="button" id="reset-btn" onclick="resetTable()" style="display:none;">Reset</button>
        </div>
        <div id="search-result"></div>
        <div class="w-100">
            <table id="data-table" class="table">
                <?php
                    $conn = new mysqli("localhost", "root", "", "appointmentbook");

                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    $result = $conn->query("SELECT id, pat_firstname,pat_surname, pat_gender,pat_email,`date`, doc_id,start_time,end_time,appointmentType,
                    `message`,CONCAT('$', FORMAT(cost, 2)),duration, `statement`
                     FROM booked_appts natural join patient natural join doctor;");

                    echo "<tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Gender</th>
                        <th>Email</th>
                        <th>Appointment Date</th>
                        <th>Doctor ID</th>
                        <th>Appointment Start Time</th>
                        <th>Appointment End Time</th>
                        <th>Appointment Type</th>
                        <th>Message</th>
                        <th>Cost</th>
                        <th>Appointment Duration</th>
                        <th>Statement</th>
                        <th>Actions</th>
                        </tr>";

                        
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        foreach ($row as $x_value) {
                            echo "<td>" . (!empty($x_value) ? htmlspecialchars($x_value) : "No Input was received by Patient.") . "</td>";
                        }
                        echo "<td>" . "<a class='btn btn-primary btn-sm' href='edit-appointment.php?id=". $row["id"] ."'>Edit</a> <a class='btn btn-danger btn-sm' href='delete-appointment.php?id=" . $row["id"] . "'>Delete</button> </td>";
                        echo "</tr>";
                    }

                    $conn->close();
                ?>
            </table>
        </div>
    </div>
</body>
</html>

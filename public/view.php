<?php
session_start();

$students = [];
if (isset($_SESSION["students"])) {
    $students = $_SESSION["students"];
}

// delete one registration
if (isset($_POST["delete"]) && is_string($_POST["delete"])) {
    $id = $_POST["delete"];
    unset($students[$id]);
    $_SESSION["students"] = $students;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Registrations</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>
</head>
<body>

<main>

<h1>View Registrations</h1>

<p class="menu">
    <a href="index.php">Registration Form</a> |
    <a href="view.php">View Registrations</a>
</p>

<div class="box">

<?php
if (count($students) == 0) {

    echo "<p>No registrations yet.</p>";

} else {

    echo "<p>Total registrations: " . count($students) . "</p>";
    echo "<label for='search'>Search</label>";
    echo "<input type='text' id='search' placeholder='Type a name, USN or workshop'>";

    echo "<div class='scroll'>";
    echo "<table id='list'>";
    echo "<tr>";
    echo "<th>Name</th><th>USN</th><th>Semester</th><th>Workshop</th><th>Delete</th>";
    echo "</tr>";

    foreach ($students as $id => $s) {
        echo "<tr class='row'>";
        echo "<td>" . htmlspecialchars($s["Full Name"]) . "</td>";
        echo "<td>" . $s["USN"] . "</td>";
        echo "<td>" . $s["Semester"] . "</td>";
        echo "<td>" . $s["Workshop"] . "</td>";
        echo "<td><form method='post' action='view.php'>";
        echo "<button name='delete' value='" . $id . "'>Delete</button>";
        echo "</form></td>";
        echo "</tr>";
    }

    echo "</table>";
    echo "</div>";
}
?>

<p class="note">Only the registrations made from this browser are shown here.</p>

</div>

<p class="footer">Thanmay BD | 4PM24CS165 | BCSL504 Web Technology Lab</p>

</main>

</body>
</html>

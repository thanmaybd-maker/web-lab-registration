<?php
session_start();

// open this page only after submitting the form
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

// get one value from the form
function getValue($field) {
    if (isset($_POST[$field]) && is_string($_POST[$field])) {
        return trim($_POST[$field]);
    }
    return "";
}

$name = getValue("name");
$usn = strtoupper(getValue("usn"));
$email = getValue("email");
$phone = getValue("phone");
$dob = getValue("dob");
$gender = getValue("gender");
$semester = getValue("semester");
$workshop = getValue("workshop");
$address = getValue("address");
$agree = getValue("agree");

$workshops = ["Web Development", "Android App Development",
              "Python Programming", "Machine Learning"];

// check all the values again in PHP
$errors = [];

if ($name == "" || strlen($name) > 100) {
    $errors[] = "Enter your name";
}
if (!preg_match("/^[0-9][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/", $usn)) {
    $errors[] = "Enter a correct USN";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a correct email";
}
if (!preg_match("/^[6-9][0-9]{9}$/", $phone)) {
    $errors[] = "Enter a 10 digit phone number";
}
if (!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $dob) || $dob >= date("Y-m-d")) {
    $errors[] = "Select a correct date of birth";
}
if (!in_array($gender, ["Male", "Female", "Other"])) {
    $errors[] = "Select gender";
}
if (!in_array($semester, ["1", "2", "3", "4", "5", "6", "7", "8"])) {
    $errors[] = "Select semester";
}
if (!in_array($workshop, $workshops)) {
    $errors[] = "Select a workshop";
}
if ($address == "" || strlen($address) > 1000) {
    $errors[] = "Enter your address";
}
if ($agree != "Yes") {
    $errors[] = "Tick the box to confirm your details";
}

// do not allow the same USN for the same workshop
if (!isset($_SESSION["students"])) {
    $_SESSION["students"] = [];
}
foreach ($_SESSION["students"] as $s) {
    if ($s["USN"] == $usn && $s["Workshop"] == $workshop) {
        $errors[] = "This USN is already registered for this workshop";
    }
}

// save the details in the session
if (count($errors) == 0) {
    $student = [
        "Full Name" => $name,
        "USN" => $usn,
        "Email" => $email,
        "Phone Number" => $phone,
        "Date of Birth" => $dob,
        "Gender" => $gender,
        "Semester" => $semester,
        "Workshop" => $workshop,
        "Address" => $address
    ];
    $_SESSION["students"][] = $student;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main>

<?php
if (count($errors) > 0) {

    echo "<h1>Registration Not Completed</h1>";
    echo "<div class='box'>";
    echo "<h2>Please correct these</h2>";
    echo "<ul class='error'>";
    foreach ($errors as $e) {
        echo "<li>" . $e . "</li>";
    }
    echo "</ul>";
    echo "<a class='button' href='index.php'>Go back to the form</a>";
    echo "</div>";

} else {

    echo "<h1>Registration Successful</h1>";
    echo "<div class='box'>";
    echo "<h2>Submitted Details</h2>";
    echo "<table>";
    foreach ($student as $key => $value) {
        echo "<tr>";
        echo "<th>" . $key . "</th>";
        echo "<td>" . htmlspecialchars($value) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<a class='button' href='index.php'>New Registration</a> ";
    echo "<a class='button' href='view.php'>View Registrations</a>";
    echo "</div>";
}
?>

<p class="footer">Thanmay BD | 4PM24CS165 | BCSL504 Web Technology Lab</p>

</main>

</body>
</html>

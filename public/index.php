<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop Registration Form</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>
</head>
<body>

<main>

<h1>Workshop Registration Form</h1>

<p class="menu">
    <a href="index.php">Registration Form</a> |
    <a href="view.php">View Registrations</a>
</p>

<div class="box">

<form id="regForm" action="submit.php" method="post" novalidate>

    <label for="name">Full Name</label>
    <input type="text" name="name" id="name">
    <span class="error" id="nameError"></span>

    <label for="usn">USN</label>
    <input type="text" name="usn" id="usn" maxlength="10" placeholder="Example: 4PM24CS001">
    <span class="error" id="usnError"></span>

    <label for="email">Email</label>
    <input type="email" name="email" id="email">
    <span class="error" id="emailError"></span>

    <label for="phone">Phone Number</label>
    <input type="tel" name="phone" id="phone" maxlength="10">
    <span class="error" id="phoneError"></span>

    <label for="dob">Date of Birth</label>
    <input type="date" name="dob" id="dob">
    <span class="error" id="dobError"></span>

    <p>Gender</p>
    <input type="radio" name="gender" value="Male" id="male">
    <label class="inline" for="male">Male</label>
    <input type="radio" name="gender" value="Female" id="female">
    <label class="inline" for="female">Female</label>
    <input type="radio" name="gender" value="Other" id="other">
    <label class="inline" for="other">Other</label>
    <br>
    <span class="error" id="genderError"></span>

    <label for="semester">Semester</label>
    <select name="semester" id="semester">
        <option value="">Select semester</option>
        <?php
        for ($i = 1; $i <= 8; $i++) {
            echo "<option value='$i'>$i</option>";
        }
        ?>
    </select>
    <span class="error" id="semesterError"></span>

    <label for="workshop">Workshop</label>
    <select name="workshop" id="workshop">
        <option value="">Select workshop</option>
        <option>Web Development</option>
        <option>Android App Development</option>
        <option>Python Programming</option>
        <option>Machine Learning</option>
    </select>
    <span class="error" id="workshopError"></span>

    <label for="address">Address</label>
    <textarea name="address" id="address" rows="3" maxlength="200"></textarea>
    <span class="note"><span id="count">0</span> / 200</span><br>
    <span class="error" id="addressError"></span>

    <p>
        <input type="checkbox" name="agree" value="Yes" id="agree">
        <label class="inline" for="agree">The above details are correct</label>
        <br>
        <span class="error" id="agreeError"></span>
    </p>

    <button type="submit">Register</button>
    <button type="reset">Clear</button>

</form>

</div>

<p class="footer">Thanmay BD | 4PM24CS165 | BCSL504 Web Technology Lab</p>

</main>

</body>
</html>

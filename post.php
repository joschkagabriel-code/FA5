<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POST Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">

<h2>POST FORM</h2>

<form method="post">
    <label>First Name</label>
    <input type="text" name="firstname" pattern="[A-Za-z ]+" required>

    <label>Middle Name</label>
    <input type="text" name="middlename" pattern="[A-Za-z ]+" required>

    <label>Last Name</label>
    <input type="text" name="lastname" pattern="[A-Za-z ]+" required>

    <label>Date of Birth</label>
    <input type="date" name="dob">

    <label>Address</label>
    <input type="text" name="address">

    <button type="submit">Submit</button>
</form>

<?php
if (isset($_POST['firstname'])) {
    echo "<div class='result'>";
    echo "<h3>Result</h3>";
    echo "First Name: " . $_POST['firstname'] . "<br>";
    echo "Middle Name: " . $_POST['middlename'] . "<br>";
    echo "Last Name: " . $_POST['lastname'] . "<br>";
    echo "Date of Birth: " . $_POST['dob'] . "<br>";
    echo "Address: " . $_POST['address'] . "<br>";
    echo "</div>";
}
?>

</div>

</body>
</html>
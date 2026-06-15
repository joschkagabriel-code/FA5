<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GET Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">

<h2>GET FORM</h2>

<form method="get">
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
if (isset($_GET['firstname'])) {
    echo "<div class='result'>";
    echo "<h3>Result</h3>";
    echo "First Name: " . $_GET['firstname'] . "<br>";
    echo "Middle Name: " . $_GET['middlename'] . "<br>";
    echo "Last Name: " . $_GET['lastname'] . "<br>";
    echo "Date of Birth: " . $_GET['dob'] . "<br>";
    echo "Address: " . $_GET['address'] . "<br>";
    echo "</div>";
}
?>

</div>

</body>
</html>
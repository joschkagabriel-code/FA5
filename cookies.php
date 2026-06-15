<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    setcookie("firstname", $_POST['firstname'], time() + 30);
    setcookie("middlename", $_POST['middlename'], time() + 30);
    setcookie("lastname", $_POST['lastname'], time() + 30);

    header("Location: cookies.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Cookies Result</title>
<link rel="stylesheet" href="style.css">

<script>
function showResults(){

    setTimeout(() => {
        document.getElementById("r10").style.display = "block";
    }, 10000);

    setTimeout(() => {
        document.getElementById("r20").style.display = "block";
    }, 20000);

    setTimeout(() => {
        document.getElementById("r30").style.display = "block";
    }, 30000);
}
</script>

</head>

<body onload="showResults()">

<div class="card">

<h2>Personal Info (Cookies)</h2>

<form method="post">
    <label>First Name</label>
    <input type="text" name="firstname" pattern="[A-Za-z ]+" required>

    <label>Middle Name</label>
    <input type="text" name="middlename" pattern="[A-Za-z ]+" required>

    <label>Last Name</label>
    <input type="text" name="lastname" pattern="[A-Za-z ]+" required>

    <button type="submit">Save Cookies</button>
</form>

<?php
if (isset($_COOKIE['firstname'])) {

    $fullName = $_COOKIE['firstname'] . " " . $_COOKIE['middlename'] . " " . $_COOKIE['lastname'];

    echo "<div class='result' id='r10' style='display:none;'>";
    echo "<strong>After 10 seconds:</strong><br>";
    echo $fullName;
    echo "</div>";

    echo "<div class='result' id='r20' style='display:none;'>";
    echo "<strong>After 20 seconds:</strong><br>";
    echo $fullName;
    echo "</div>";

    echo "<div class='result' id='r30' style='display:none;'>";
    echo "<strong>After 30 seconds:</strong><br>";
    echo $fullName;
    echo "</div>";
}
?>

</div>

</body>
</html>
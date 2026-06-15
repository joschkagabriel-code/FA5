<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $_SESSION["color1"] = $_POST["color1"];
    $_SESSION["color2"] = $_POST["color2"];
    $_SESSION["color3"] = $_POST["color3"];
    $_SESSION["color4"] = $_POST["color4"];
    $_SESSION["color5"] = $_POST["color5"];

    header("Location: ResultColors.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Favorite Colors</title>
<link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="card">

<h2>Favorite Colors</h2>

<form method="post">

    <label>Color 1</label>
    <input type="text" name="color1" pattern="[A-Za-z ]+" required>

    <label>Color 2</label>
    <input type="text" name="color2" pattern="[A-Za-z ]+" required>

    <label>Color 3</label>
    <input type="text" name="color3" pattern="[A-Za-z ]+" required>

    <label>Color 4</label>
    <input type="text" name="color4" pattern="[A-Za-z ]+" required>

    <label>Color 5</label>
    <input type="text" name="color5" pattern="[A-Za-z ]+" required>

    <button type="submit">Save Colors</button>

</form>

</div>

</body>
</html>
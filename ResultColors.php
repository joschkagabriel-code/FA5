<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Results</title>
<link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="card">

<h2>Your Favorite Colors</h2>

<?php if (isset($_SESSION["color1"])): ?>

<div class="result">

    <h3>Session Results</h3>

    <div class="item">
        <span>Color 1</span>
        <p><?php echo $_SESSION["color1"]; ?></p>
    </div>

    <div class="item">
        <span>Color 2</span>
        <p><?php echo $_SESSION["color2"]; ?></p>
    </div>

    <div class="item">
        <span>Color 3</span>
        <p><?php echo $_SESSION["color3"]; ?></p>
    </div>

    <div class="item">
        <span>Color 4</span>
        <p><?php echo $_SESSION["color4"]; ?></p>
    </div>

    <div class="item">
        <span>Color 5</span>
        <p><?php echo $_SESSION["color5"]; ?></p>
    </div>

</div>

<?php else: ?>

<p class="error">No session found</p>

<?php endif; ?>

</div>

</body>
</html>
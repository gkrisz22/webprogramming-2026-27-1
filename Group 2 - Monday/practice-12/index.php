<?php
session_start();

if(!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

// $_GET, $_POST, $_SESSION
$_SESSION["visits"] = ($_SESSION["visits"] ?? 0) + 1;

print_r($_SESSION);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Members area</title>
</head>
<body>
    <h1>Members area</h1>

    <p>Hello, <?= $_SESSION["user"]["username"] ?>! Your role is <?= $_SESSION["user"]["role"] ?>.</p>

    <p>Visits in this session: <?= $_SESSION["visits"] ?></p>

    <p><a href="admin.php">Admin page</a></p>

    <p><a href="logout.php">Log out</a></p>
</body>
</html>

<?php
// Step e: only admins may open this page

session_start();

if(!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

if($_SESSION["user"]["role"] !== "admin") {
    http_response_code(403);
    echo "Only admins can access this page.";
    exit;
}

require_once "db.class.php";
use Webprogramming\Db;

$db = new Db("sqlite:./users.db");

$users = $db->query("SELECT id, username, role FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin page</title>
</head>
<body>
    <h1>Admin page</h1>

    <table border="1" cellpadding="6">
        <tr><th>id</th><th>username</th><th>role</th></tr>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user["id"] ?></td>
                <td><?= htmlspecialchars($user["username"]) ?></td>
                <td><?= $user["role"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="index.php">Back to the members area</a></p>
</body>
</html>

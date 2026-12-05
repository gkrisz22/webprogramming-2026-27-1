<?php
// Open http://localhost:8080/setup.php to create users.db.
// Open it again at any time to reset the table to these two users.

$pdo = new PDO("sqlite:./users.db");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec("DROP TABLE IF EXISTS users");

$pdo->exec("
    CREATE TABLE users (
        id       INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT    NOT NULL UNIQUE,
        password TEXT    NOT NULL,
        role     TEXT    NOT NULL DEFAULT 'member'
    )
");

// We never store the password itself, only its hash.
$insert = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, :role)");
$insert->execute(["username" => "anna", "password" => password_hash("secret", PASSWORD_DEFAULT), "role" => "admin"]);
$insert->execute(["username" => "ben",  "password" => password_hash("secret", PASSWORD_DEFAULT), "role" => "member"]);

$users = $pdo->query("SELECT * FROM users")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Setup</title>
</head>
<body>
    <p>users.db is ready. Both passwords are <b>secret</b>.</p>
    <ul>
        <?php foreach ($users as $user): ?>
            <li><?= $user["username"] ?> (<?= $user["role"] ?>)</li>
        <?php endforeach; ?>
    </ul>
    <p><a href="login.php">Log in</a></p>
</body>
</html>

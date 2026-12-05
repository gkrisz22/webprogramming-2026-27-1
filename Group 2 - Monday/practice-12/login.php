<?php
session_start();
$error = "";

require_once "db.class.php";
// include_once "db.class.php";
use Webprogramming\Db;
$db = new Webprogramming\Db("sqlite:./users.db");

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    $user = $db->query("SELECT * FROM users WHERE username = :username", ["username" => $username])[0] ?? null;


    if($user && password_verify($password, $user["password"])) {
        $_SESSION["user"] = ["username" => $username, "role" => $user["role"]];
        //echo "User found and logged in!";
        header("Location: index.php");
        exit;
    }
    else {
        echo "Wrong credentials";
    }

}



// Step b: check the username and the password here
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Log in</title>
</head>
<body>
    <h1>Log in</h1>

    <p><?= $error ?></p>

    <form method="post">
        <p>
            <label>Username<br>
                <input name="username" value="<?= htmlspecialchars($_POST["username"] ?? "") ?>">
            </label>
        </p>
        <p>
            <label>Password<br>
                <input type="password" name="password">
            </label>
        </p>
        <button>Log in</button>
    </form>
</body>
</html>

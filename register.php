<?php

session_start();
include_once("connection.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $pdo->prepare("
        INSERT INTO users (username, email, password)
        VALUES (:username, :email, :password)
    ");

    $stmt->execute([
        "username" => $username,
        "email" => $email,
        "password" => $password
    ]);

    $_SESSION["success"] = "Account aangemaakt! Je kunt nu inloggen.";

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
</head>
<body>

<h2>Register</h2>

<form method="POST">

<div>
<label>Username</label>
<input type="text" name="username" required>
</div>

<div>
<label>Email</label>
<input type="email" name="email" required>
</div>

<div>
<label>Password</label>
<input type="password" name="password" required>
</div>

<button type="submit">Register</button>

</form>

<p>Heb je al een account? <a href="login.php">Login</a></p>

</body>
</html>
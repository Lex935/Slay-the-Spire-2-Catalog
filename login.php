<?php

session_start();
include_once("connection.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $pdo->prepare("
        SELECT * FROM users
        WHERE username = :username
    ");

    $stmt->execute([
        "username" => $username
    ]);

    $user = $stmt->fetch();

    if ($user && $user["password"] === $password) {

        $_SESSION["loggedInUser"] = $user["id"];

        header("Location: index.php");
        exit;
    }

    $error = "Gebruikersnaam of wachtwoord klopt niet.";
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
</head>

<body>

    <h2>Login</h2>

    <form method="POST">

        <div>
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">Login</button>

    </form>

    <?php if (isset($error)) { ?>
        <p style="color:red"><?= $error ?></p>
    <?php } ?>

    <p>Nog geen account? <a href="register.php">Register</a></p>

</body>

</html>
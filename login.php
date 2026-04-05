<?php
session_start();
require 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = $_POST['login'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE login=?");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password']) || $password === $user['password']) {
            $_SESSION['user'] = $user;
            header("Location: index.php");
            exit();
        } else {
            $error = "Неверный пароль";
        }
    } else {
        $error = "Пользователь не найден";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Авторизация</title>
    <link rel="shortcut icon" href="image.png" type="image/png">
    <style>
    body { text-align: center }
    form { text-align: center;}
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

<div class="container-3">
    <h2>Авторизация</h2>

    <form method="POST">
        <center>
        <input type="text" name="login" placeholder="Логин" required>
        <input type="password" name="password" placeholder="Пароль" required>
        </center>
        <button class="btn">Войти</button>
    </form>

    <p class="error"><?= $error ?></p>
</div>

<p><a href="register.php">Еще не зарегистрированы? Регистрация</a></p>
<link rel="stylesheet" href="css\style.css">
</body>
</html>
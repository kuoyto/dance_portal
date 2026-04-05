<?php
session_start();
require 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    // Проверка
    if (strlen($login) < 6) {
        $error = "Логин минимум 6 символов";
    } elseif (strlen($password) < 8) {
        $error = "Пароль минимум 8 символов";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (login, password, full_name, phone, email) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $login, $password_hash, $full_name, $phone, $email);

        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Ошибка: логин уже существует";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="shortcut icon" href="image.png" type="image/png">
    <style>
    body { text-align: center }
    form { text-align: center;}
    </style>
</head>
<body>
    <?php include 'includes\header.php'; ?>
    <div class="container-3">
    <h2>Регистрация</h2>

    <form method="POST">
        <center>
        <input type="text" name="login" placeholder="Логин" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <input type="text" name="full_name" placeholder="ФИО" required>
        <input type="text" name="phone" placeholder="8(XXX)XXX-XX-XX" required>
        <input type="email" name="email" placeholder="Email" required>
        </center>
        <button class="btn" type="submit">Создать пользователя</button>
    </form>

    <p class="error"><?= $error ?></p>
</div>

<p><a href="login.php">Уже есть аккаунт? Войти</a></p>
<link rel="stylesheet" href="css\style.css">
</body>
</html>
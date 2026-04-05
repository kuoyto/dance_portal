<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Dance Portal</title>
    <link rel="shortcut icon" href="image.png" type="image/png">
    <link rel="stylesheet" href="/dance_portal/css/style.css">
</head>
<body>

<div class="header">
    <div class="logo">Dance Portal</div>

    <div class="nav">
        <a href="index.php">Главная</a>

        <?php if (isset($_SESSION['user'])): ?>
            <a href="my_application.php">Мои записи</a>
            <a href="create_application.php">Записаться</a>
            <a href="directions.php">Расписание</a>

            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="admin.php">Админка</a>
            <?php endif; ?>

            <a href="logout.php">Выйти (<?= $_SESSION['user']['login'] ?>)</a>
        <?php else: ?>
            <a href="login.php">Войти</a>
            <a href="register.php">Регистрация</a>
        <?php endif; ?>
    </div>
</div>
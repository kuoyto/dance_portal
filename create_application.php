<?php
session_start();
require 'db.php';

// Проверка авторизации
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Получаем группы из БД
$groups = $conn->query("SELECT groups.*, directions.name AS direction_name 
                        FROM groups 
                        LEFT JOIN directions ON groups.direction_id = directions.id");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user']['id'];
    $group_id = $_POST['group_id'];
    $title = $_POST['title'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $payment = $_POST['payment'];

    $stmt = $conn->prepare("INSERT INTO applications (user_id, group_id, title, date, time, payment_method) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissss", $user_id, $group_id, $title, $date, $time, $payment);

    if ($stmt->execute()) {
        $message = "Заявка успешно отправлена!";
    } else {
        $message = "Ошибка при отправке";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container-2 form-container">
    <h2>Запись на занятие</h2>

    <form method="POST">

        <div class="form-group">
            <label>Название заявки</label>
            <input type="text" name="title" required>
        </div>

        <div class="form-group">
            <label>Выберите группу</label>
            <select name="group_id" required>
                <option value="">-- Выберите --</option>
                <?php while ($g = $groups->fetch_assoc()): ?>
                    <option value="<?= $g['id'] ?>">
                        <?= $g['name'] ?> (<?= $g['direction_name'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Дата</label>
            <input type="date" name="date" required>
        </div>

        <div class="form-group">
            <label>Время</label>
            <input type="time" name="time" required>
        </div>

        <div class="form-group">
            <label>Способ оплаты</label>
            <select name="payment" required>
                <option value="cash">Наличные</option>
                <option value="card">Карта</option>
            </select>
        </div>

        <button class="btn">Отправить</button>
    </form>

    <p class="success"><?= $message ?></p>
</div>
<?php include 'includes\footer.php'; ?>
</body>
</html>
<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

// Обработка отзыва
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['review'])) {
    $app_id = $_POST['app_id'];
    $review = $_POST['review'];

    $stmt = $conn->prepare("UPDATE applications SET review=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sii", $review, $app_id, $user_id);
    $stmt->execute();
}

$user_id = $_SESSION['user']['id'];

// пагинация
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// фильтр
$where = "WHERE applications.user_id = $user_id";

if (!empty($_GET['status'])) {
    $status = $_GET['status'];
    $where .= " AND applications.status='$status'";
}

if (!empty($_GET['group_id'])) {
    $group_id = (int)$_GET['group_id'];
    $where .= " AND applications.group_id=$group_id";
}

// общее количество
$count_result = $conn->query("SELECT COUNT(*) as total FROM applications $where");
$total = $count_result->fetch_assoc()['total'];
$pages = ceil($total / $limit);

// заявки
$result = $conn->query("
    SELECT applications.*, groups.name AS group_name
    FROM applications
    LEFT JOIN groups ON applications.group_id = groups.id
    $where
    ORDER BY applications.id DESC
    LIMIT $limit OFFSET $offset
");

$groups = $conn->query("SELECT * FROM groups");
?>

<?php include 'includes/header.php'; ?>

<div class="container-2">
    <h2>Мои записи</h2>

    <?php if ($result->num_rows == 0): ?>
        <p>У вас пока нет записей</p>
    <?php else: ?>
        <form method="GET">
    <select name="status">
        <option value="">Все статусы</option>
        <option>Новая</option>
        <option>В рассмотрении</option>
        <option>В работе</option>
        <option>Выполнено</option>
        <option>Отменено</option>
    </select>

    <select name="group_id">
        <option value="">Все группы</option>
        <?php while ($g = $groups->fetch_assoc()): ?>
            <option value="<?= $g['id'] ?>">
                <?= $g['name'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <button class="btn">Фильтр</button>
</form>

<br>
        <?php while ($row = $result->fetch_assoc()): ?>
            
            <div class="card">
                <h3><?= $row['title'] ?></h3>

                <p><b>Группа:</b> <?= $row['group_name'] ?></p>
                <p><b>Дата:</b> <?= $row['date'] ?></p>
                <p><b>Время:</b> <?= $row['time'] ?></p>
                <p><b>Статус:</b> 
                    <span class="status" data-status="<?= $row['status'] ?>">
    <?= $row['status'] ?>
</span>
                </p>

                <!-- Отзыв -->
                <?php if ($row['status'] == 'Выполнено'): ?>
                    <form method="POST">
                        <input type="hidden" name="app_id" value="<?= $row['id'] ?>">

                        <textarea name="review" placeholder="Оставьте отзыв"><?= $row['review'] ?></textarea>

                        <button class="btn">Сохранить отзыв</button>
                    </form>
                <?php endif; ?>

            </div>

        <?php endwhile; ?>

    <?php endif; ?>

</div>
<?php include 'includes\footer.php'; ?>
</body>
</html>
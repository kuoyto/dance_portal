<?php
session_start();
require 'db.php';

// Проверка: только админ
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Смена статуса
if (isset($_POST['status']) && isset($_POST['app_id'])) {
    $status = $_POST['status'];
    $app_id = $_POST['app_id'];

    $stmt = $conn->prepare("UPDATE applications SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $app_id);
    $stmt->execute();
}

// добавление направления
if (isset($_POST['add_direction'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO directions (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $description);
        $stmt->execute();
    }

    $query = $_SERVER['QUERY_STRING'];
    header("Location: admin.php?$query");
    exit();
}

// удаление
if (isset($_GET['delete_direction'])) {
    $id = (int)$_GET['delete_direction'];
    $conn->query("DELETE FROM directions WHERE id=$id");

    $query = $_SERVER['QUERY_STRING'];
    header("Location: admin.php?$query");
    exit();
}

// редактирование
if (isset($_POST['edit_direction'])) {
    $id = (int)$_POST['id'];
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    $stmt = $conn->prepare("UPDATE directions SET name=?, description=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $description, $id);
    $stmt->execute();

    $query = $_SERVER['QUERY_STRING'];
    header("Location: admin.php?$query");
    exit();
}

// добавление группы
if (isset($_POST['add_group'])) {
    $name = trim($_POST['group_name']);
    $direction_id = (int)$_POST['direction_id'];
    $schedule = trim($_POST['schedule']);

    if (!empty($name) && $direction_id > 0) {
        $stmt = $conn->prepare("INSERT INTO groups (name, direction_id, schedule) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $name, $direction_id, $schedule);
        $stmt->execute();
    }

    $query = $_SERVER['QUERY_STRING'];
    header("Location: admin.php?$query");
    exit();
}

// удаление
if (isset($_GET['delete_group'])) {
    $id = (int)$_GET['delete_group'];
    $conn->query("DELETE FROM groups WHERE id=$id");

    $query = $_SERVER['QUERY_STRING'];
    header("Location: admin.php?$query");
    exit();
}

// редактирование
if (isset($_POST['edit_group'])) {
    $id = (int)$_POST['id'];
    $name = trim($_POST['group_name']);
    $direction_id = (int)$_POST['direction_id'];
    $schedule = trim($_POST['schedule']);

    $stmt = $conn->prepare("UPDATE groups SET name=?, direction_id=?, schedule=? WHERE id=?");
    $stmt->bind_param("sisi", $name, $direction_id, $schedule, $id);
    $stmt->execute();

    $query = $_SERVER['QUERY_STRING'];
    header("Location: admin.php?$query");
    exit();
}

// Фильтр
$where = "";
if (!empty($_GET['status'])) {
    $status = $_GET['status'];
    $where = "WHERE applications.status='$status'";
}

// пагинация
$limit = 3;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// фильтр
$where = "WHERE 1";

if (!empty($_GET['status'])) {
    $status = $_GET['status'];
    $where .= " AND applications.status='$status'";
}

// общее количество
$count_result = $conn->query("SELECT COUNT(*) as total FROM applications $where");
$total = $count_result->fetch_assoc()['total'];
$pages = ceil($total / $limit);

// заявки
$result = $conn->query("
    SELECT applications.*, users.login, groups.name AS group_name
    FROM applications
    LEFT JOIN users ON applications.user_id = users.id
    LEFT JOIN groups ON applications.group_id = groups.id
    $where
    ORDER BY applications.id DESC
    LIMIT $limit OFFSET $offset
");

// ===== НАПРАВЛЕНИЯ =====
$limit_dir = 3;
$page_dir = isset($_GET['page_dir']) ? (int)$_GET['page_dir'] : 1;

if ($page_dir < 1) $page_dir = 1;

// считаем
$res = $conn->query("SELECT COUNT(*) as total FROM directions");
$total_dir = $res->fetch_assoc()['total'];

$pages_dir = ($total_dir > 0) ? ceil($total_dir / $limit_dir) : 1;

if ($page_dir > $pages_dir) $page_dir = 1;

$offset_dir = ($page_dir - 1) * $limit_dir;

// получаем данные
$directions = $conn->query("
    SELECT * FROM directions
    ORDER BY id DESC
    LIMIT $limit_dir OFFSET $offset_dir
");

// ===== ПАГИНАЦИЯ ГРУПП =====
$limit_grp = 3;
$page_grp = isset($_GET['page_grp']) ? (int)$_GET['page_grp'] : 1;

if ($page_grp < 1) $page_grp = 1;

// общее количество
$count_grp = $conn->query("SELECT COUNT(*) as total FROM groups");
$total_grp = $count_grp->fetch_assoc()['total'];

$pages_grp = ($total_grp > 0) ? ceil($total_grp / $limit_grp) : 1;

if ($page_grp > $pages_grp) $page_grp = 1;

$offset_grp = ($page_grp - 1) * $limit_grp;

// выборка
$groups = $conn->query("
    SELECT groups.*, directions.name AS direction_name
    FROM groups
    LEFT JOIN directions ON groups.direction_id = directions.id
    ORDER BY groups.id DESC
    LIMIT $limit_grp OFFSET $offset_grp
");

//получение данных
$dir_for_select = $conn->query("SELECT * FROM directions");
?>
<?php include 'includes/header.php'; ?>

<div class="container">
    <h2>Заявки</h2>

    <!-- Фильтр -->
    <form method="GET">
        <select name="status">
            <option value="">Все</option>
            <option>Новая</option>
            <option>В рассмотрении</option>
            <option>В работе</option>
            <option>Выполнено</option>
            <option>Отменено</option>
        </select>
        <button class="btn">Фильтр</button>
    </form>

    <br>

    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Пользователь</th>
            <th>Заявка</th>
            <th>Группа</th>
            <th>Дата</th>
            <th>Время</th>
            <th>Оплата</th>
            <th>Статус</th>
            <th>Действие</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['login'] ?></td>
            <td><?= $row['title'] ?></td>
            <td><?= $row['group_name'] ?></td>
            <td><?= $row['date'] ?></td>
            <td><?= $row['time'] ?></td>
            <td><?= $row['payment_method'] ?></td>

            <td>
                <span class="status-1 <?= $row['status'] ?>">
                    <?= $row['status'] ?>
                </span>
            </td>

            <td>
                <form method="POST">
                    <input type="hidden" name="app_id" value="<?= $row['id'] ?>">

                    <select name="status">
                        <option>Новая</option>
                        <option>В рассмотрении</option>
                        <option>В работе</option>
                        <option>Выполнено</option>
                        <option>Отменено</option>
                    </select>

                    <button class="btn">OK</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <div style="margin-top:20px;">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a href="?page=<?= $i ?>&status=<?= $_GET['status'] ?? '' ?>" class="btn">
            <?= $i ?>
        </a>
    <?php endfor; ?>
</div>
</div>

<div class="container">
    <h2>Список направлений</h2>

<?php
while ($d = $directions->fetch_assoc()):
?>
    <div class="card">
        <form method="POST">
        <input type="hidden" name="id" value="<?= $d['id'] ?>">

        <input type="text" name="name" value="<?= $d['name'] ?>" required>
        <textarea name="description"><?= $d['description'] ?></textarea>

        <button name="edit_direction" class="btn">Сохранить</button>
        <a href="?delete_direction=<?= $d['id'] ?>" class="btn danger">Удалить</a>
        </form>
    </div>
<?php endwhile; ?>
<?php if ($total_dir > 0): ?>
<div>
<?php for ($i = 1; $i <= $pages_dir; $i++): ?>
    <a href="?page_dir=<?= $i ?>&page_grp=<?= $page_grp ?>&page=<?= $page ?>"
       class="btn"
       style="<?= $i == $page_dir ? 'background:black;color:white;' : '' ?>">
        <?= $i ?>
    </a>
<?php endfor; ?>
</div>
<?php endif; ?>
<br>    
<h3>Добавить направление</h3>
<form method="POST">
    <input type="text" name="name" placeholder="Название направления" required>
    <textarea name="description" placeholder="Описание"></textarea>
    <button class="btn" name="add_direction">Добавить</button>
</form>
</div>

<div class="container">
    <h2>Список групп</h2>

<?php
while ($g = $groups->fetch_assoc()):
?>
    <div class="card">
        <form method="POST">
        <input type="hidden" name="id" value="<?= $g['id'] ?>">

        <input type="text" name="group_name" value="<?= $g['name'] ?>" required>

        <select name="direction_id">
            <?php
            $dir_for_select->data_seek(0);
            while ($d = $dir_for_select->fetch_assoc()):
            ?>
                <option value="<?= $d['id'] ?>" <?= $d['id'] == $g['direction_id'] ? 'selected' : '' ?>>
                    <?= $d['name'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <input type="text" name="schedule" value="<?= $g['schedule'] ?>">

        <button name="edit_group" class="btn">Сохранить</button>
        <a href="?delete_group=<?= $g['id'] ?>&page_grp=<?= $page_grp ?>&page_dir=<?= $page_dir ?>&page=<?= $page ?>" 
   class="btn danger">
   Удалить
</a>
    </form>
    </div>
<?php endwhile; ?>
<?php if ($total_grp > 0): ?>
<div>
    <?php for ($i = 1; $i <= $pages_grp; $i++): ?>
        <a href="?page_grp=<?= $i ?>&page_dir=<?= $page_dir ?>&page=<?= $page ?>"
           class="btn"
           style="<?= $i == $page_grp ? 'background:black;color:white;' : '' ?>">
            <?= $i ?>
        </a>
    <?php endfor; ?>
</div>
<?php endif; ?>
<br>
    <h3>Добавить группу</h3>

<form method="POST">
    <input type="text" name="group_name" placeholder="Название группы" required>

    <select name="direction_id" required>
        <option value="">Выберите направление</option>
        <?php while ($d = $dir_for_select->fetch_assoc()): ?>
            <option value="<?= $d['id'] ?>">
                <?= $d['name'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <input type="text" name="schedule" placeholder="Расписание (например: Пн 18:00)">
    
    <button class="btn" name="add_group">Добавить</button>
</form>
</div>
</body>
</html>
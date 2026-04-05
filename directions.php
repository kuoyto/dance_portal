<?php
session_start();
require 'db.php';

// Получаем направления + группы
$result = $conn->query("
    SELECT directions.name AS direction_name,
           directions.description,
           groups.name AS group_name,
           groups.schedule,
           groups.teacher
    FROM directions
    LEFT JOIN groups ON groups.direction_id = directions.id
    ORDER BY directions.name
");
?>

<?php include 'includes/header.php'; ?>

<main>
    <h1>Направления и группы</h1>


    <?php
    $current_direction = "";

    while ($row = $result->fetch_assoc()):
    ?>

        <?php if ($current_direction != $row['direction_name']): ?>
            <?php if ($current_direction != "") echo "</div>"; ?>

            <div class="direction-block">
                <h2><?= $row['direction_name'] ?></h2>
                <p><?= $row['description'] ?></p>

                <div class="groups">
        <?php 
            $current_direction = $row['direction_name'];
        endif; 
        ?>

        <?php if ($row['group_name']): ?>
            <div class="group-card">
                <h4><?= $row['group_name'] ?></h4>
                <p><b>Расписание:</b> <?= $row['schedule'] ?></p>
                <p><b>Преподаватель:</b> <?= $row['teacher'] ?></p>
            </div>
        <?php endif; ?>
        <hr>
    <?php endwhile; ?>
    
    </div>
</main>
<?php include 'includes\footer.php'; ?>
</body>
</html>
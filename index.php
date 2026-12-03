<?php
require_once 'db.php';
$result = $conn->query('SELECT * FROM users');
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Главная страница</title></head>
<body>
<h1>Список студентов</h1>
<a href="add.php"><b>Добавить нового студента</b></a>
<hr>
<ul>
<?php while ($row = $result->fetch_assoc()): ?>
    <li><a href="user.php?id=<?= (int)$row['id'] ?>"><?= htmlspecialchars($row['name']) ?></a></li>
<?php endwhile; ?>
</ul>
</body>
</html>

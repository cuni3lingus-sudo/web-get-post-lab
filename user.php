<?php
require_once 'db.php';
$user = null;

// Обработка GET-параметра id
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM users WHERE id = $id");
    $user = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Профиль студента</title></head>
<body>
<a href="index.php">Назад к списку</a>
<hr>
<?php if ($user): ?>
    <h1>Карточка студента</h1>
    <p><b>ID:</b> <?= (int)$user['id'] ?></p>
    <p><b>Имя:</b> <?= htmlspecialchars($user['name']) ?></p>
    <p><b>Email:</b> <?= htmlspecialchars($user['email']) ?></p>
<?php else: ?>
    <p>Студент не найден!</p>
<?php endif; ?>
</body>
</html>

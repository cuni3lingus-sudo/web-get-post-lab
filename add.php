<?php
require_once 'db.php';
$message = '';

// Обработка POST-запроса
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['student_name'] ?? '');
    $email = trim($_POST['student_email'] ?? '');

    if ($name !== '' && $email !== '') {
        // Подготовленный запрос защищает от SQL-инъекций
        $stmt = $conn->prepare('INSERT INTO users (name, email) VALUES (?, ?)');
        $stmt->bind_param('ss', $name, $email);
        $stmt->execute();
        $message = "<p style='color: green;'>Студент добавлен!</p>";
    } else {
        $message = "<p style='color: red;'>Заполните все поля!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Добавить студента</title></head>
<body>
<a href="index.php">Назад к списку</a>
<hr>
<h1>Форма добавления нового студента</h1>
<?= $message ?>
<form action="add.php" method="POST">
    <label>Имя студента:</label><br>
    <input type="text" name="student_name" maxlength="50" required><br><br>
    <label>Email:</label><br>
    <input type="email" name="student_email" maxlength="50" required><br><br>
    <input type="submit" value="Сохранить в БД">
</form>
</body>
</html>

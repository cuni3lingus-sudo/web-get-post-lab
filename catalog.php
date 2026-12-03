<?php
require_once 'db.php';
$error = '';

// Обработка POST-запроса: добавление товара
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['prod_title'] ?? '');
    $price = str_replace(',', '.', trim($_POST['prod_price'] ?? ''));

    // Валидация
    if ($title === '' || mb_strlen($title) > 100) {
        $error = 'Название: от 1 до 100 символов.';
    } elseif (!is_numeric($price) || $price < 0 || $price > 99999999.99) {
        $error = 'Цена должна быть неотрицательным числом.';
    } else {
        $stmt = $conn->prepare('INSERT INTO products (title, price) VALUES (?, ?)');
        $stmt->bind_param('sd', $title, $price);
        $stmt->execute();
        header('Location: catalog.php'); // защита от повторной отправки
        exit;
    }
}

$result = $conn->query('SELECT id, title FROM products ORDER BY id');
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Каталог товаров</title></head>
<body>
<a href="index.php">К списку студентов</a>
<hr>
<h1>Каталог товаров</h1>
<ul>
<?php while ($row = $result->fetch_assoc()): ?>
    <li><a href="product.php?id=<?= (int)$row['id'] ?>"><?= htmlspecialchars($row['title']) ?></a></li>
<?php endwhile; ?>
</ul>

<h2>Добавить товар</h2>
<?php if ($error !== ''): ?>
    <p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<form action="catalog.php" method="POST">
    <label>Название:</label><br>
    <input type="text" name="prod_title" maxlength="100" required><br><br>
    <label>Цена:</label><br>
    <input type="number" name="prod_price" min="0" step="0.01" required><br><br>
    <input type="submit" value="Сохранить">
</form>
</body>
</html>

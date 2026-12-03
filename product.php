<?php
require_once 'db.php';

// Карточка товара по GET-параметру id
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT id, title, price FROM products WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Карточка товара</title></head>
<body>
<a href="catalog.php">Назад к каталогу</a>
<hr>
<?php if ($product): ?>
    <h1><?= htmlspecialchars($product['title']) ?></h1>
    <p><b>ID:</b> <?= (int)$product['id'] ?></p>
    <p><b>Цена:</b> <?= htmlspecialchars($product['price']) ?> руб.</p>
<?php else: ?>
    <p>Товар не найден!</p>
<?php endif; ?>
</body>
</html>

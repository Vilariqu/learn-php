<?php 
require_once __DIR__ . "/connect.php";
if (!isset($_GET['id'])) :
  http_response_code(404);
  ?> <h1>Товар не найден</h1> <?php
  exit;
endif;
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) :
  http_response_code(404);
  ?> <h1>Товар не найден</h1> <?php
  exit;
endif;
$in_stock = $product['in_stock'] ? "Да" : "Нет"; ?>
<div class="name"><h3>Название: <?= htmlspecialchars($product['name']) ?></h3></div>
<?php
echo "Описание: " . htmlspecialchars($product['description']);
echo "<br>";
echo "Цена: " . htmlspecialchars($product['price']);
echo "<br>";
echo "В наличии: " . $in_stock;
echo "<br>";
echo "<br>";
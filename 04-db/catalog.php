<?php 
require_once __DIR__ . "/connect.php"; 
$products = $pdo->query("SELECT * FROM products") -> fetchAll();

foreach ($products as $product) :
  $in_stock = $product['in_stock'] ? "Да" : "Нет"; ?>
  <div class="name"><h3>Название: <a href="product.php?id=<?= $product['id'] ?>"><?= htmlspecialchars($product['name']) ?></a></h3></div>
  <?php
  echo "Описание: " . htmlspecialchars($product['description']);
  echo "<br>";
  echo "Цена: " . htmlspecialchars($product['price']);
  echo "<br>";
  echo "В наличии: " . $in_stock;
  echo "<br>";
  echo "<br>";
endforeach;
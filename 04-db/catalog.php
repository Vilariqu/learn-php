<?php 
require_once __DIR__ . "/connect.php"; 
$products = $pdo->query("SELECT * FROM products") -> fetchAll();
if (isset($_GET['error']) && $_GET['error'] === 'has_orders') : 
  echo "Нельзя удалить: товар есть в заказах";
endif;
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
  ?>
  <form action="delete.php" method="post"><input type="hidden" name="id" value="<?= $product['id'] ?>"><button type="submit" onclick="return confirm('Удалить товар?')">Удалить</button></form>
  <?php endforeach; 
  echo "<br>"; ?>

  <h4><a href="add.php">[Добавить товар]</a></h4>
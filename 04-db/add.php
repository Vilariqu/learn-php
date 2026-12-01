<?php
$errors = [];
$name = '';
$desc = '';
$price = '';
$in_stock = 1; 

require_once __DIR__ . "/connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') :
  $name = trim($_POST['name']);
  $desc = trim($_POST['desc']);
  $price = trim($_POST['price']);
  $in_stock = isset($_POST['in_stock']) ? 1 : 0 ;

  if (empty($name)) :
    $errors['name'] = "Введите имя товара";
  endif;

  if (!is_numeric($price)) :
    $errors['price'] = "Цена должна быть числом";
  elseif ($price <= 0) :
    $errors['price'] = "Цена должна быть больше 0";
  endif;

  if (empty($errors)) :
    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, in_stock) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $desc, $price, $in_stock]);
    header("Location: catalog.php");
    exit;
  endif;
endif;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Добавление товара</title>
</head>
<body>
  <div class="form__inner">
    <h1>Добавление товара</h1>
    <?php if (!empty($errors)) : ?>
      </ul>
      <?php foreach ($errors as $error) : ?>
        <li><?= htmlspecialchars($error) ?></li>
      <?php endforeach; ?>
      </ul>
    <?php endif;?>
    <form action="" method="post">
      <div class="form__item">
        <label for="name" class="form__label">Имя товара:</label>
        <div class="form__input">
          <input type="text" name="name" id="name" value="<?= htmlspecialchars($name) ?>">
        </div>
      </div>
      <div class="form__item">
        <label for="desc" class="form__label">Описание товара:</label>
        <div class="form__input">
          <textarea name="desc" id="desc"><?= htmlspecialchars($desc) ?></textarea>
        </div>
      </div>
      <div class="form__item">
        <label for="price" class="form__label">Цена товара:</label>
        <div class="form__input">
          <input type="number" step="0.01" name="price" id="price" value="<?= htmlspecialchars($price) ?>">
        </div>
      </div>
      <div class="form__item">
        <label for="in_stock" class="form__label">В наличии?</label>
        <div class="form__input">
          <input type="checkbox" name="in_stock" id="in_stock" <?= $in_stock ? 'checked' : '' ?>>
        </div>
      </div>
      <div class="form__btn">
        <button type="submit">Добавить</button>
      </div>
    </form>
  </div>
</body>
</html>

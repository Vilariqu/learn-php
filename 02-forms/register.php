<?php
$login = '';
$email = '';
$errors = [];
$success = false;


if ($_SERVER['REQUEST_METHOD'] === 'POST') :
  $login = trim($_POST['login']);
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);
  $confirm_password = trim($_POST['confirm_password']);

  $errors = [];

  if (empty($login)) :
    $errors['login'] = "Введите логин";
  elseif (mb_strlen($login) < 6) :
    $errors['login'] = "Логин минимум 6 символов";
  elseif (preg_match('/^[a-zA-Z0-9]+$/', $login) !== 1) :
    $errors['login'] = "Логин должен содержать только латиницу и цифры";
  endif;

  if (empty($email)) :
    $errors['email'] = "Введите почту";
  elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) :
    $errors['email'] = "Неправильный формат почты";
  endif;

  if (empty($password)) :
    $errors['password'] = "Введите пароль";
  elseif (mb_strlen($password) < 8) :
    $errors['password'] = "Пароль минимум 8 символов";
  endif;

  if (empty($confirm_password)) :
    $errors['confirm_password'] = "Введите пароль ещё раз";
  elseif ($password !== $confirm_password) :
    $errors['confirm_password'] = "Пароли не совпадают";
  endif;

  $success = empty($errors);

endif;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Регистрация</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="form__inner">
    <?php if ($success) : ?>
      <p class="form__success">
        <?= "Регистрация прошла успешно!"; ?>
      </p>
      <?php elseif(!empty($errors)) : ?>
      <ul class="form__errors">
        <?php foreach($errors as $value) : ?>
          <li><?= $value ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif;?>
      <form class= "form__box" action="" method="post">
        <div class="form__item">
          <label class="form__label" for="login">Логин:</label>
          <input type="text" name="login" id="login" value="<?= htmlspecialchars($login)?>" placeholder=" Пример: vasya23">
        </div>
        <div class="form__item">
          <label class="form__label" for="email">Почта:</label>
          <input type="email" name="email" id="email" value="<?= htmlspecialchars($email)?>" placeholder=" Пример: mail@mail.ru">
        </div>
        <div class="form__item">
          <label class="form__label" for="password">Пароль:</label>
          <input type="password" name="password" id="password">
        </div>
        <div class="form__item">
          <label class="form__label" for="confirm_password">Подтверждение пароля:</label>
          <input type="password" name="confirm_password" id="confirm_password">
        </div>
        <div class="form__item">
          <button type="submit">Отправить</button>
        </div>      
    </form>
  </div>
</body>
</html>


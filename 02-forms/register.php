<?php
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
?>

<?php if (empty($errors)) : ?>
  <ul class="form__success">
    <?= "<li>Регистрация прошла успешно!</li>"; ?>
  </ul>
  <?php else :
    foreach($errors as $value) : ?>
      <ul class="form__errors">
      <?= "<li>$value</li>" . "<br>"; ?>
      </ul>
<?php endforeach;
  endif;
endif;
?>
<link rel="stylesheet" href="style.css">
<div class="form__inner">
    <form class= "form__box" action="" method="post">
      <div class="form__item">
        <label class="form__label" for="login">Логин:</label><br>
        <input type="text" name="login" id="login" value="<?= $login?>" placeholder=" Пример: vasya23"><br>
      </div>
      <div class="form__item">
        <label class="form__label" for="email">Почта:</label><br>
        <input type="text" name="email" id="email" value="<?= $email?>" placeholder=" Пример: mail@mail.ru"><br>
      </div>
      <div class="form__item">
        <label class="form__label" for="password">Пароль:</label><br>
        <input type="password" name="password" id="password"><br>
      </div>
      <div class="form__item">
        <label class="form__label" for="confirm_password">Подтверждение пароля:</label><br>
        <input type="password" name="confirm_password" id="confirm_password"><br>
      </div>
      <div class="form__item">
        <button type="submit">Отправить</button>
      </div>      
  </form>
</div>


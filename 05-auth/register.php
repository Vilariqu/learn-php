<?php
session_start();
if (isset($_SESSION['user_id'])) :
  header("Location: profile.php");
  exit;
endif;
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

?>
<div class="form__inner">
  <?php if (!empty($errors)) : ?>
  <ul>
  <?php foreach($errors as $error) : ?>
    <li><?= $error ?></li>
  <?php endforeach?>
  </ul>
  <?php endif; ?>
  <form action="handlers/register.php" method="post">
    <div class="form__item">
      <label for="login" class="form__label">Введите логин:</label>
      <div class="form__input"><input type="text" name="login" id="login" value="<?= htmlspecialchars($old['login'] ?? '') ?>"></div>
    </div>
    <div class="form__item">
      <label for="email" class="form__label">Введите почту:</label>
      <div class="form__input"><input type="email" name="email" id="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>"></div>
    </div>
    <div class="form__item">
      <label for="password" class="form__label">Введите пароль:</label>
      <div class="form__input"><input type="password" name="password" id="password"></div>
    </div>
    <div class="form__btn"><button type="submit">Отправить</button></div>
    <a href="login.php">Уже есть аккаунт? Войти</a>
  </form>
</div>
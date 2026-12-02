<?php
session_start();
$errors = [];

$login = '';
$password = '';
$email = '';

require_once __DIR__ . "/../connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') :
$login = trim($_POST['login']);
$password = $_POST['password'];
$email = trim($_POST['email']);
$loginTaken = '';
$emailTaken = '';

$stmt = $pdo->prepare("SELECT login FROM users WHERE login = ?");
$stmt->execute([$login]);
$loginTaken = $stmt->fetch() ? 1 : 0;

$stmt = $pdo->prepare("SELECT email FROM users WHERE email = ?");
$stmt->execute([$email]);
$emailTaken = $stmt->fetch() ? 1 : 0;

  if (empty($login)) :
    $errors['login'] = "Введите логин";
  elseif (mb_strlen($login) < 6) :
    $errors['login'] = "Логин минимум 6 символов";
  elseif ($loginTaken === 1) :
    $errors['login'] = "Логин уже занят";
  elseif (preg_match('/^[a-zA-Z0-9]+$/', $login) !== 1) :
    $errors['login'] = "Логин должен содержать только латиницу и цифры";
  endif;

  if (empty($email)) :
    $errors['email'] = "Введите почту";
  elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) :
    $errors['email'] = "Неправильный формат почты";
  elseif ($emailTaken === 1) :
    $errors['email'] = "Почта уже занята";
  endif;

  if (empty($password)) :
    $errors['password'] = "Введите пароль";
  elseif (mb_strlen($password) < 8) :
    $errors['password'] = "Пароль минимум 8 символов";
  endif;

  if (empty($errors)) :
    $stmt = $pdo->prepare("INSERT INTO users (login, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$login, $email, password_hash($password, PASSWORD_DEFAULT)]);
    $_SESSION['user_id'] = $pdo->lastInsertID();
    $_SESSION['login'] = $login;
    header("Location: ../profile.php");
    exit;
  else :
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = ['login' => $login, 'email' => $email];
    header("Location: ../register.php");
    exit;
  endif;

endif;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') :
  header("Location: ../register.php");
  exit;
endif;

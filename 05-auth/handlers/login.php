<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') :
  header("Location: ../login.php");
  exit;
endif;

require_once __DIR__ . "/../connect.php";

$errors = [];

$login = '';
$password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') :
  $login = trim($_POST['login']);
  $password = $_POST['password'];

  if (empty($login)) :
    $errors['login'] = "Введите логин";
  endif;

  if (empty($password)) :
    $errors['password'] = "Введите пароль";
  endif;

  if (empty($errors)) :
    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password'])) :
      $errors['user'] = "Неправильный логин или пароль";
    endif;
  endif;

  if (empty($errors)) :
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['login'] = $user['login'];
    header("Location: ../profile.php");
    exit;
  else :
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = ['login' => $login];
    header("Location: ../login.php");
    exit;
  endif;
endif;
<?php
session_start();
if (!isset($_SESSION['user_id'])) :
  header('Location: login.php');
  exit;
endif;
if ($_SESSION['role'] !== 'admin') :
  header('Location: profile.php');
  exit;
endif;

require_once __DIR__ . "/connect.php";

$users = $pdo->query("SELECT users.login, users.email, roles.name FROM users JOIN roles ON users.role_id = roles.id")->fetchAll();
?>
<table>
  <tr>
    <th>Login</th>
    <th>Email</th>
    <th>Role</th>
  </tr>
  <?php foreach ($users as $user) :?>
  <tr>
    <td><?= htmlspecialchars($user['login'])?></td>
    <td><?= htmlspecialchars($user['email'])?></td>
    <td><?= htmlspecialchars($user['name'])?></td>
  </tr>
  <?php endforeach; ?>
</table>
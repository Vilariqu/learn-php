<?php
session_start();
if (!isset($_SESSION['user_id'])) :
  header("Location: login.php");
  exit;
endif;
$login = $_SESSION['login'];
echo "Привет, " . htmlspecialchars($login) . "!";
?>
<form action="handlers/logout.php" method="post"><button type="submit">Выйти</button></form>
<?php if (($_SESSION['role'] ?? '') === 'admin') : ?>
  <a href="admin.php">Админ-панель</a>
<?php endif; ?>
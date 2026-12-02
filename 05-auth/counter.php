<?php
session_start();

if (!isset($_SESSION['view_count'])) : 
  $_SESSION['view_count'] = 0;
endif;

$_SESSION['view_count']++;

if (isset($_GET['reset'])) :
  $_SESSION['view_count'] = 0;
  header("Location: counter.php");
  exit;
endif;

echo "Ты открыл эту страницу " . $_SESSION['view_count'] . " раз";
?>
<h2><a href="?reset">Сбросить</a></h2>
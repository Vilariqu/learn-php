<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) :
  header("Location: catalog.php");
  exit;
endif;
$id = $_POST['id'];
require_once __DIR__ . "/connect.php";
  try {
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    header("Location: catalog.php");
  } catch(PDOException $e) {
    header("Location: catalog.php?error=has_orders");
  }

exit;
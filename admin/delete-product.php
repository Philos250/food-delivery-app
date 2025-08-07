<?php
session_start();
include_once "../config/db.php";

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'superadmin'])) {
  header("Location: ../api/login.php");
  exit;
}

if (isset($_GET['id'])) {
  $productId = $_GET['id'];

  $db = (new Database())->getConnection();
  $stmt = $db->prepare("SELECT image FROM products WHERE id = ?");
  $stmt->execute([$productId]);
  $product = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($product) {
    $imgPath = "../uploads/" . $product['image'];
    if (file_exists($imgPath)) {
      unlink($imgPath);
    }

    $delStmt = $db->prepare("DELETE FROM products WHERE id = ?");
    $delStmt->execute([$productId]);

    header("Location: admin-products.php?deleted=1");
    exit;
  }
}

header("Location: admin-products.php?error=1");
exit;
?>
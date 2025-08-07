<?php
// update-product.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include_once "../config/db.php";

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'superadmin'])) {
  header("Location: ../api/login.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['product_id'];
  $name = $_POST['name'] ?? '';
  $category_id = $_POST['category_id'] ?? '';
  $description = $_POST['description'] ?? '';
  $price = $_POST['price'] ?? '';
  $stock = $_POST['stock'] ?? '';

  $db = (new Database())->getConnection();

  // Fetch existing image
  $stmt = $db->prepare("SELECT image FROM products WHERE id = ?");
  $stmt->execute([$id]);
  $existingProduct = $stmt->fetch(PDO::FETCH_ASSOC);

  $imageName = $existingProduct['image'];

  if (!empty($_FILES['image']['name'])) {
    $uploadDir = "../uploads/";
    $imageName = time() . "_" . basename($_FILES['image']['name']);
    $targetFile = $uploadDir . $imageName;
    move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
  }
  $stmt = $db->prepare("UPDATE products 
                      SET name=?, description=?, price=?, stock=?, image=?, category_id=?, updated_at=NOW() 
                      WHERE id=?");
  $result = $stmt->execute([
  $name,
  $description,
  $price,
  $stock,
  $imageName,
  $category_id,
  $id
]);

  if ($result) {
    header("Location: admin-products.php?success=1");
    exit;
  } else {
    header("Location: admin-products.php?error=1");
    exit;
  }
}
?>
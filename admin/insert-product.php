<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include_once "../config/db.php";

// Ensure admin or superadmin
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'superadmin'])) {
  header("Location: ../api/login.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'] ?? '';
  $description = $_POST['description'] ?? '';
  $price = $_POST['price'] ?? '';
  $stock = $_POST['stock'] ?? '';
  $category_id = $_POST['category_id'] ?? '';
  $image = $_FILES['image'];

  if ($name && $description && $price && $stock && $category_id && $image && $image['name']) {
    $uploadDir = "../uploads/";
    $imageName = time() . "_" . basename($image['name']);
    $targetFile = $uploadDir . $imageName;

    // Handle upload
    if (move_uploaded_file($image['tmp_name'], $targetFile)) {
      try {
        $db = (new Database())->getConnection();
        $stmt = $db->prepare("INSERT INTO products 
        (name, description, price, stock, image, category_id, created_by, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        $result = $stmt->execute([
          $name,
          $description,
          $price,
          $stock,
          $imageName,
          $category_id,
          $_SESSION['user_id']
        ]);

        if ($result) {
          header("Location: admin-products.php?success=1");
          exit;
        } else {
          error_log("Insert failed: " . implode(" | ", $stmt->errorInfo()));
        }
      } catch (PDOException $e) {
        error_log("PDOException: " . $e->getMessage());
      }
    } else {
      error_log("Image upload failed. Error Code: " . $image['error']);
    }
  } else {
    error_log("Validation failed: missing fields.");
  }

  // for error handling
  header("Location: admin-products.php?error=1");
  exit;
}
?>
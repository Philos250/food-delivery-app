<?php
session_start();
include_once "../config/db.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: ../api/login.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'] ?? '';
  $phone = $_POST['phone'] ?? '';
  $email = $_POST['email'] ?? '';
  $userId = $_SESSION['user_id'];

  // Simple validation by using PHP
  if (empty($name) || empty($phone) || empty($email)) {
    header("Location: dashboard.php?error=1");
    exit;
  }

  $db = (new Database())->getConnection();

  $query = "UPDATE users SET name = :name, phone = :phone, email = :email WHERE id = :id";
  $stmt = $db->prepare($query);
  $stmt->bindParam(":name", $name);
  $stmt->bindParam(":phone", $phone);
  $stmt->bindParam(":email", $email);
  $stmt->bindParam(":id", $userId);

  if ($stmt->execute()) {
    $_SESSION['user_name'] = $name; // update session value too
    header("Location: dashboard.php?success=1");
    exit;
  } else {
    header("Location: dashboard.php?error=2");
    exit;
  }
}
?>

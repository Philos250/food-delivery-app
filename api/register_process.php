<?php
include_once "../config/db.php";

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$phone = $_POST['phone'] ?? '';

if (!$name || !$email || !$password) {
  die("Please fill all required fields.");
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$db = (new Database())->getConnection();

$query = "INSERT INTO users (name, email, password, phone) VALUES (:name, :email, :password, :phone)";
$stmt = $db->prepare($query);
$stmt->bindParam(":name", $name);
$stmt->bindParam(":email", $email);
$stmt->bindParam(":password", $hashedPassword);
$stmt->bindParam(":phone", $phone);

try {
  $stmt->execute();
  header("Location: login.php");
  exit;
} catch (PDOException $e) {
  die("Error: " . $e->getMessage());
}
?>
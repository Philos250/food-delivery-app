<?php
session_start();
include_once "../config/db.php";

// Sanitize inputs
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    header("Location: login.php?error=missing_fields");
    exit;
}

$db = (new Database())->getConnection();

// Prepare and execute query
$query = "SELECT * FROM users WHERE email = :email";
$stmt = $db->prepare($query);
$stmt->bindParam(":email", $email);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Verify password and handle login
if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_phone'] = $user['phone'];
    $_SESSION['user_email'] = $user['email'];

    // Redirect based on role
    switch ($user['role']) {
        case 'admin':
        case 'superadmin':
            header("Location: ../admin/dashboard.php");
            break;
        case 'user':
        default:
            header("Location: ../index.php");
            break;
    }
    exit;
} else {
    // Invalid credentials
    header("Location: login.php?error=invalid_credentials");
    exit;
}
?>
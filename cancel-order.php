<?php
session_start();
include_once "config/db.php";

if (!isset($_POST['order_id']) || !isset($_SESSION['user_id'])) {
    header("Location: order-history.php");
    exit;
}

$orderId = $_POST['order_id'];
$userId = $_SESSION['user_id'];

$db = (new Database())->getConnection();
$stmt = $db->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status = 'pending'");
$stmt->execute([$orderId, $userId]);

header("Location: order-history.php");
exit;
?>
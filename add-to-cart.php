<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $id = $_POST['product_id'];

    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    // Optionally prevent duplicates
    if (!in_array($id, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $id;
    }

    echo json_encode(['success' => true, 'count' => count($_SESSION['cart'])]);
    exit;
}

echo json_encode(['success' => false]);
?>

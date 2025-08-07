<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $id = $_POST['product_id'];
    if (!empty($_SESSION['cart'])) {
        $_SESSION['cart'] = array_filter($_SESSION['cart'], function ($pid) use ($id) {
            return $pid != $id;
        });
    }
    header("Location: cart.php");
    exit;
}
header("Location: cart.php");
exit;
?>
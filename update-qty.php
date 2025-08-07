<?php
session_start();
if (isset($_POST['product_id'], $_POST['action'])) {
    $id = $_POST['product_id'];
    $action = $_POST['action'];

    if (!isset($_SESSION['quantities'][$id])) {
        $_SESSION['quantities'][$id] = 1;
    }

    if ($action === 'increase') {
        $_SESSION['quantities'][$id]++;
    } elseif ($action === 'decrease' && $_SESSION['quantities'][$id] > 1) {
        $_SESSION['quantities'][$id]--;
    }
}
header("Location: cart.php");
exit;
?>
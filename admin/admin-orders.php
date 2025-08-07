<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

include_once "../config/db.php";

// Ensure only logged-in admin or superadmin can access
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'superadmin'])) {
    header("Location: ../api/login.php");
    exit;
}

$db = (new Database())->getConnection();

// Fetch all orders
$stmt = $db->query("SELECT od.*, u.name as customer_name 
                    FROM order_details od 
                    LEFT JOIN users u ON od.user_id = u.id 
                    ORDER BY od.created_at DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Orders</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        .order-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            color: white;
        }
        .order-table th, .order-table td {
            padding: 10px;
            border: 1px solid #444;
        }
        .order-table th {
            background-color: #222;
        }
        .download-btn {
            background-color: #138160;
            color: white;
            padding: 0.6rem 1.2rem;
            border: none;
            margin-bottom: 1rem;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <header class="top-nav">
        <div class="nav-left"><h2 style="color:white;">Admin Panel</h2></div>
        <div class="nav-right">
            <span class="admin-name">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <a href="../logout.php" class="logout-link">Logout</a>
        </div>
    </header>

    <section class="profile-section">
        <div class="profile-sidebar">
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="admin-products.php">Products</a></li>
                <li class="active"><a href="admin-orders.php">Orders</a></li>
            </ul>
        </div>

        <div class="profile-form-box">
            <form method="post" action="download-orders-pdf.php">
                <button type="submit" class="download-btn">Download Orders PDF</button>
            </form>

            <table class="order-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Placed On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td><?= htmlspecialchars($order['customer_name'] ?: $order['full_name']) ?></td>
                            <td><?= $order['phone'] ?></td>
                            <td><?= $order['street'] ?>, <?= $order['district'] ?>, <?= $order['sector'] ?>, <?= $order['cell'] ?></td>
                            <td><?= ucfirst($order['payment_method']) ?></td>
                            <td><?= ucfirst($order['status']) ?></td>
                            <td><?= number_format($order['total_amount'], 2) ?> RWF</td>
                            <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</body>
</html>
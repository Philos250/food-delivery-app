<?php
session_start();
include_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: api/login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$db = (new Database())->getConnection();

// Fetch all user orders
$orderStmt = $db->prepare("SELECT * FROM order_details WHERE user_id = ? ORDER BY created_at DESC");
$orderStmt->execute([$userId]);
$orders = $orderStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Order History - Food Delivery</title>
  <link rel="stylesheet" href="styles.css" />
</head>

<body>
  <!-- Navigation (you can reuse header partial) -->
  <header class="top-nav">
    <div class="nav-left"><input type="text" placeholder="Search here..." class="search-box" /></div>
    <div class="nav-center">
      <a href="index.php">Home</a>
      <a href="#">Restaurants</a>
      <a href="#">About Us</a>
      <a href="order-history.php" class="nav-link active">Orders</a>
    </div>
    <div class="nav-right">
      <span class="user-name"><a href="profile.php"><?= htmlspecialchars($_SESSION['user_name']) ?></a></span>
      <a href="cart.php" class="cart-container">
        <img src="images/cart-icon.svg" alt="Cart" class="cart-icon">
        <span class="cart-count"><?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?></span>
      </a>
    </div>
  </header>

  <!-- Profile Layout -->
  <section class="profile-section">
    <div class="profile-sidebar">
      <ul>
        <li><a href="profile.php">My Profile</a></li>
        <li class="active"><a href="order-history.php">Order History</a></li>
        <!-- <li><a href="my-addresses.php">My Addresses</a></li> -->
      </ul>
    </div>

    <div class="profile-orders">
      <?php if (empty($orders)): ?>
        <p>No orders found.</p>
      <?php else: ?>
        <?php foreach ($orders as $order): ?>
          <div class="order-card">
            <div class="order-details">
              <p class="order-id"><strong>Order ID:</strong> #<?= $order['id'] ?></p>
              <p><strong>Date:</strong> <?= date('d M Y, H:i', strtotime($order['created_at'])) ?></p>
              <p><strong>Payment:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
              <p><strong>Status:</strong> 
                <span class="badge status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
              </p>
              <p><strong>Address:</strong> <?= $order['street'] ?>, <?= $order['district'] ?>, <?= $order['sector'] ?>, <?= $order['cell'] ?></p>
              <p><strong>Total:</strong> <?= number_format($order['total_amount'], 2) ?> RWF</p>

              <!-- Order Items -->
              <ul>
                <?php
                $itemStmt = $db->prepare("
                  SELECT oi.*, p.name, p.image 
                  FROM order_items oi 
                  JOIN products p ON oi.product_id = p.id 
                  WHERE oi.order_id = ?
                ");
                $itemStmt->execute([$order['id']]);
                $items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($items as $item): ?>
                  <li>
                    <img src="uploads/<?= htmlspecialchars($item['image']) ?>" width="40" />
                    <?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?> 
                    @ <?= number_format($item['price'], 2) ?> RWF
                  </li>
                <?php endforeach; ?>
              </ul>

              <?php if ($order['status'] === 'pending'): ?>
                <form action="cancel-order.php" method="POST">
                  <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                  <button class="reorder-btn danger" onclick="return confirm('Are you sure to cancel this order?')">Cancel Order</button>
                </form>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-columns">
      <div class="footer-col"><h4>Company</h4><ul><li><a href="#">About us</a></li></ul></div>
      <div class="footer-col"><h4>Support</h4><ul><li><a href="#">Help center</a></li></ul></div>
      <div class="footer-col"><h4>Stay up to date</h4><input type="email" placeholder="Your email address" /></div>
    </div>
    <div class="footer-bottom"><p>&copy; 2025 Food Delivery Website. All rights reserved.</p></div>
  </footer>

</body>
</html>
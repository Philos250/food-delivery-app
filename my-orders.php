<?php
session_start();
include_once "config/db.php";

// Redirect logged-in users to their secure order history
if (isset($_SESSION['user_id'])) {
    header("Location: order-history.php");
    exit;
}

// Check if guest order data is available in session
if (!isset($_SESSION['guest_order'])) {
    echo "<p style='text-align:center;margin-top:100px;'>No guest order found. Please place an order first.</p>";
    exit;
}

$guestOrder = $_SESSION['guest_order'];
$orderId = $guestOrder['id'];

$db = (new Database())->getConnection();

// Fetch order items
$stmt = $db->prepare("
    SELECT oi.*, p.name, p.image 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$orderId]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Guest Orders - Food Delivery</title>
  <link rel="stylesheet" href="styles.css" />
</head>

<body>
  <!-- Top Navigation -->
  <header class="top-nav">
    <div class="nav-left"><input type="text" placeholder="Search here..." class="search-box" /></div>
    <div class="nav-center">
      <a href="index.php">Home</a>
      <a href="#">Restaurants</a>
      <a href="#">About Us</a>
      <a href="my-orders.php" class="nav-link active">My Order</a>
    </div>
    <div class="nav-right">
      <a href="cart.php" class="cart-container">
        <img src="images/cart-icon.svg" alt="Cart" class="cart-icon">
        <span class="cart-count"><?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?></span>
      </a>
    </div>
  </header>

  <!-- Guest Order Display -->
  <section class="profile-section">
    <div class="profile-orders">
      <div class="order-card">
        <div class="order-details">
          <p class="order-id"><strong>Order ID:</strong> #<?= $guestOrder['id'] ?></p>
          <p><strong>Date:</strong> <?= date('d M Y, H:i', strtotime($guestOrder['created_at'])) ?></p>
          <p><strong>Payment:</strong> <?= htmlspecialchars($guestOrder['payment_method']) ?></p>
          <p><strong>Status:</strong> 
            <span class="badge status-<?= $guestOrder['status'] ?>"><?= ucfirst($guestOrder['status']) ?></span>
          </p>
          <p><strong>Address:</strong> <?= $guestOrder['street'] ?>, <?= $guestOrder['district'] ?>, <?= $guestOrder['sector'] ?>, <?= $guestOrder['cell'] ?></p>
          <p><strong>Total:</strong> <?= number_format($guestOrder['total_amount'], 2) ?> RWF</p>

          <ul>
            <?php foreach ($items as $item): ?>
              <li>
                <img src="uploads/<?= htmlspecialchars($item['image']) ?>" width="40" />
                <?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?> 
                @ <?= number_format($item['price'], 2) ?> RWF
              </li>
            <?php endforeach; ?>
          </ul>

          <p style="color:red;"><em>Note: You can't cancel this order because you're not logged in.</em></p>
        </div>
      </div>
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
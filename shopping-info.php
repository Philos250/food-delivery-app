<?php
session_start();
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

$cartDetails = $_SESSION['cart_details'] ?? [];

$subtotal = 0;
foreach ($cartDetails as $item) {
    $subtotal += $item['subtotal'];
}

$tax1 = 0 * $subtotal; // 5% tax *0.05
$tax2 = 0 * $subtotal; // 3% tax *0.03
$discount = 0 * $subtotal; // 2% discount *0.02
$total = $subtotal + $tax1 + $tax2 - $discount;

// Store total cart + tax for next step
$_SESSION['cart_summary'] = [
    'subtotal' => $subtotal,
    'tax1' => $tax1,
    'tax2' => $tax2,
    'discount' => $discount,
    'total' => $total
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Info - Food Delivery</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <!-- Top Navigation -->
    <header class="top-nav">
        <div class="nav-left">
            <input type="text" placeholder="Search food..." class="search-box">
        </div>
        <div class="nav-center">
            <a href="index.php" class="nav-link">Home</a>
            <a href="#">Restaurants</a>
            <a href="#">About us</a>
        </div>
        <div class="nav-right">
            <a href="../food-delivery-app/api/login.php"><button class="nav-btn">Login</button></a>
            <a href="../food-delivery-app/api/register.php"><button class="nav-btn">Register</button></a>
            <a href="cart.php" class="cart-container">
                <img src="images/cart-icon.svg" alt="Cart" class="cart-icon">
                <span class="cart-count"><?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?></span>
            </a>
        </div>
    </header>
    <!-- Progress Bar -->
    <section class="cart-progress">
        <div class="progress-steps">
            <div class="step">
                <a href="cart.php">
                    <span>1</span>
                    <p>Shopping Cart</p>
                </a>
            </div>
            <div class="step active">
                <span>2</span>
                <p>Shopping Info</p>
            </div>
            <div class="step">
                <span>3</span>
                <p>Address</p>
            </div>
            <div class="step">
                <span>4</span>
                <p>Payment Method</p>
            </div>
        </div>
    </section>
    <!-- Shopping Info Summary -->
    <section class="cart-section">
        <div class="cart-box">
            <?php foreach ($cartDetails as $item): ?>
            <div class="summary-row">
                <span><?= htmlspecialchars($item['name']) ?> x <?= $item['qty'] ?></span>
                <span><?= number_format($item['subtotal'], 2) ?> RWF</span>
            </div>
            <?php endforeach; ?>
            <hr class="summary-line">
            <div class="summary-row total-line">
                <span>Subtotal</span>
                <span><?= number_format($subtotal, 2) ?> RWF</span>
            </div>
            <div class="summary-row">
                <span>Tax 1</span>
                <span><?= number_format($tax1, 2) ?> RWF</span>
            </div>
            <div class="summary-row">
                <span>VAT</span>
                <span><?= number_format($tax2, 2) ?> RWF</span>
            </div>
            <div class="summary-row">
                <span>Discount</span>
                <span>−<?= number_format($discount, 2) ?> RWF</span>
            </div>
            <hr class="summary-line">
            <div class="summary-row total-final">
                <strong>Total</strong>
                <strong><?= number_format($total, 2) ?> RWF</strong>
            </div>

            <div class="cart-next-btn">
                <a href="select-address-form.php">
                    <button class="order-btn">Next</button>
                </a>
            </div>
        </div>
    </section>
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-columns">
            <div class="footer-col">
                <h4>Company</h4>
                <ul>
                    <li>
                        <a href="#">About</a>
                    </li>
                    <li>
                        <a href="#">Blog</a>
                    </li>
                    <li>
                        <a href="#">Careers</a>
                    </li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Support</h4>
                <ul>
                    <li>
                        <a href="#">Help Center</a>
                    </li>
                    <li>
                        <a href="#">Terms</a>
                    </li>
                    <li>
                        <a href="#">Privacy</a>
                    </li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Stay up to date</h4>
                <input type="email" placeholder="Enter your email">
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Food Delivery Website. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>
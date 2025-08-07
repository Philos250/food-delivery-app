<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once "config/db.php";

$db = (new Database())->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get data from SESSION and POST
    $name     = $_SESSION['full_name'] ?? '';
    $phone    = $_SESSION['phone'] ?? '';
    $street   = $_SESSION['street'] ?? '';
    $district = $_SESSION['district'] ?? '';
    $sector   = $_SESSION['sector'] ?? '';
    $cell     = $_SESSION['cell'] ?? '';
    $userId   = $_SESSION['user_id'] ?? null;
    $paymentMethod = $_POST['payment_method'] ?? 'cash_on_delivery';
    $cartDetails   = $_SESSION['cart_details'] ?? [];

    // Validate required data
    if (empty($name) || empty($phone) || empty($street) || empty($district) || empty($sector) || empty($cell) || empty($cartDetails)) {
        die("Missing required order data.");
    }

    // Check stock before inserting
    foreach ($cartDetails as $item) {
        $check = $db->prepare("SELECT stock FROM products WHERE id = ?");
        $check->execute([$item['id']]);
        $product = $check->fetch(PDO::FETCH_ASSOC);

        if (!$product || $product['stock'] < $item['qty']) {
            die("Insufficient stock for product ID: " . $item['id']);
        }
    }

    // Calculate total
    $total = 0;
    foreach ($cartDetails as $item) {
        $subtotal = isset($item['subtotal']) ? (float)$item['subtotal'] : ($item['qty'] * $item['price']);
        $total += $subtotal;
    }

    // Insert into order_details
    $stmt = $db->prepare("
        INSERT INTO order_details 
        (user_id, full_name, phone, street, district, sector, cell, payment_method, status, total_amount) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)
    ");
    $stmt->execute([$userId, $name, $phone, $street, $district, $sector, $cell, $paymentMethod, $total]);
    $orderId = $db->lastInsertId();

    // Insert each item and update stock
    foreach ($cartDetails as $item) {
        $stmt = $db->prepare("
            INSERT INTO order_items (order_id, product_id, quantity, price) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([
            $orderId,
            $item['id'],
            $item['qty'],
            $item['price']
        ]);

        // Reduce stock
        $updateStock = $db->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
        $updateStock->execute([$item['qty'], $item['id'], $item['qty']]);
    }

    // Store guest order in session if user not logged in
    if (!$userId) {
        $_SESSION['guest_order'] = [
            'id' => $orderId,
            'full_name' => $name,
            'phone' => $phone,
            'street' => $street,
            'district' => $district,
            'sector' => $sector,
            'cell' => $cell,
            'payment_method' => $paymentMethod,
            'status' => 'pending',
            'total_amount' => $total,
            'created_at' => date('Y-m-d H:i:s'),
        ];
    }

    // Clean session
    unset($_SESSION['cart']);
    unset($_SESSION['cart_details']);
    unset($_SESSION['full_name']);
    unset($_SESSION['phone']);
    unset($_SESSION['street']);
    unset($_SESSION['district']);
    unset($_SESSION['sector']);
    unset($_SESSION['cell']);

    // Redirect accordingly
    if ($userId) {
        header("Location: order-history.php");
    } else {
        header("Location: my-orders.php");
    }
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Payment - Food Delivery</title>
    <link rel="stylesheet" href="styles.css" />
</head>

<body>

    <!-- Top Navigation -->
    <header class="top-nav">
        <div class="nav-left">
            <input type="text" placeholder="Search food..." class="search-box" />
        </div>
        <div class="nav-center">
            <a href="index.php" class="nav-link">Home</a>
            <a href="#">Restaurants</a>
            <a href="#">About us</a>
        </div>
        <div class="nav-right">
            <?php if (isset($_SESSION['user_name'])): ?>
            <span class="user-name"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <a href="index.php?logout=true"><button class="nav-btn danger">Logout</button></a>
            <?php else: ?>
            <a href="api/login.php"><button class="nav-btn">Login</button></a>
            <a href="api/register.php"><button class="nav-btn">Register</button></a>
            <?php endif; ?>
            <a href="cart.php" class="cart-container">
                <img src="images/cart-icon.svg" alt="Cart" class="cart-icon">
                <span class="cart-count"><?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?></span>
            </a>
        </div>
    </header>

    <!-- Progress Bar -->
    <section class="cart-progress">
        <div class="progress-steps">
            <div class="step"><span>1</span>
                <p>Shopping Cart</p>
            </div>
            <div class="step"><span>2</span>
                <p>Shopping Info</p>
            </div>
            <div class="step"><span>3</span>
                <p>Address</p>
            </div>
            <div class="step active"><span>4</span>
                <p>Payment Method</p>
            </div>
        </div>
    </section>

    <!-- Payment Methods -->
    <section class="cart-section">
        <div class="cart-box">

            <form action="payment.php" method="POST" class="payment-form">

                <!-- Credit/Debit Cards -->
                <div class="payment-method selected">
                    <label>
                        <input type="radio" name="payment_method" value="card" checked required />
                        <span class="method-title">Credit & Debit cards</span>
                        <span class="card-icons">
                            <img src="images/visa.png" alt="Visa" />
                            <img src="images/mastercard.png" alt="Mastercard" />
                            <img src="images/maestro.png" alt="Maestro" />
                        </span>
                    </label>

                    <div class="card-fields">
                        <div class="form-group">
                            <label>Cardholder Name</label>
                            <input type="text" name="card_name" placeholder="Name on card" />
                        </div>
                        <div class="form-group">
                            <label>Card Number</label>
                            <input type="text" name="card_number" placeholder="XXXX XXXX XXXX XXXX" />
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>End Date</label>
                                <div class="date-inputs">
                                    <input type="text" name="exp_month" placeholder="MM" />
                                    <input type="text" name="exp_year" placeholder="YYYY" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label>CVV</label>
                                <input type="text" name="cvv" placeholder="XXX" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sofort -->
                <div class="payment-method">
                    <label>
                        <input type="radio" name="payment_method" value="sofort" />
                        <span class="method-title">Online banking & direct debit</span>
                        <img src="images/sofort.png" alt="Sofort" class="pay-logo" />
                    </label>
                </div>

                <!-- PayPal -->
                <div class="payment-method">
                    <label>
                        <input type="radio" name="payment_method" value="paypal" />
                        <span class="method-title">Pay with Paypal</span>
                        <img src="images/paypal.png" alt="PayPal" class="pay-logo" />
                    </label>
                </div>

                <!-- Cash -->
                <div class="payment-method">
                    <label>
                        <input type="radio" name="payment_method" value="cash_on_delivery" />
                        <span class="method-title">Cash on delivery</span>
                    </label>
                </div>

                <div class="form-check">
                    <input type="checkbox" id="agree" required />
                    <label for="agree">I have read & accepted all terms and conditions</label>
                </div>

                <button type="submit" class="order-btn">Pay Now</button>
            </form>
        </div>
    </section>


    <!-- Footer -->
    <footer class="footer">
        <div class="footer-columns">
            <div class="footer-col">
                <h4>Company</h4>
                <ul>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Careers</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Support</h4>
                <ul>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Terms</a></li>
                    <li><a href="#">Privacy</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Stay up to date</h4>
                <input type="email" placeholder="Enter your email" />
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Food Delivery Website. All rights reserved.</p>
        </div>
    </footer>

</body>

</html>
<?php
session_start();

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

include_once "config/db.php";

$db = (new Database())->getConnection();

$cartItems = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    $placeholders = rtrim(str_repeat('?,', count($_SESSION['cart'])), ',');
    $stmt = $db->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($_SESSION['cart']);
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - Food Delivery</title>
    <link rel="stylesheet" href="styles.css">
    <style>
    .qty-controls {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .qty-btn,
    .remove-btn {
        padding: 6px 10px;
        background-color: #e48525;
        color: #fff;
        border: none;
        cursor: pointer;
        font-weight: bold;
    }

    .remove-btn {
        background-color: crimson;
    }

    .cart-box {
        padding: 1rem;
    }

    .cart-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #ccc;
        padding: 10px 0;
    }

    .cart-details {
        flex-grow: 1;
        margin-left: 20px;
    }
    </style>
</head>

<body>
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
            <?php if (isset($_SESSION['user_name'])): ?>
            <span class="user-name"><a href="profile.php"><?= htmlspecialchars($_SESSION['user_name']) ?></a></span>
            <a href="index.php?logout=true"><button class="nav-btn danger">Logout</button></a>
            <a href="cart.php" class="cart-container">
                <img src="images/cart-icon.svg" alt="Cart" class="cart-icon">
                <span class="cart-count"><?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?></span>
            </a>
            <?php else: ?>
            <a href="api/login.php"><button class="nav-btn">Login</button></a>
            <a href="api/register.php"><button class="nav-btn">Register</button></a>
            <a href="cart.php" class="cart-container">
                <img src="images/cart-icon.svg" alt="Cart" class="cart-icon">
                <span class="cart-count"><?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?></span>
            </a>
            <?php endif; ?>
        </div>

    </header>

    <section class="cart-progress">
        <div class="progress-steps">
            <div class="step active"><span>1</span>
                <p>Shopping Cart</p>
            </div>
            <div class="step"><span>2</span>
                <p>Shopping Info</p>
            </div>
            <div class="step"><span>3</span>
                <p>Address</p>
            </div>
            <div class="step"><span>4</span>
                <p>Payment Method</p>
            </div>
        </div>
    </section>

    <section class="cart-section">
        <p class="cart-heading">You have <?= count($cartItems) ?> item(s) in your cart</p>
        <div class="cart-box">
            <?php foreach ($cartItems as $item): ?>
            <div class="cart-item">
                <img src="uploads/<?= htmlspecialchars($item['image']) ?>" width="80">
                <div class="cart-details">
                    <h3><?= htmlspecialchars($item['name']) ?></h3>
                    <p><?= number_format($item['price'], 2) ?> RWF</p>
                    <div class="qty-controls">
                        <form method="post" action="update-qty.php">
                            <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                            <button type="submit" name="action" value="decrease" class="qty-btn">-</button>
                            <span><?= $_SESSION['quantities'][$item['id']] ?? 1 ?></span>
                            <button type="submit" name="action" value="increase" class="qty-btn">+</button>
                        </form>
                        <form method="post" action="remove-from-cart.php">
                            <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                            <button type="submit" class="remove-btn">Remove</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <?php
            // Save cart items with quantities into session for shopping-info.php
            $_SESSION['cart_details'] = [];
            foreach ($cartItems as $item) {
                $_SESSION['cart_details'][] = [
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'qty' => $_SESSION['quantities'][$item['id']] ?? 1,
                    'subtotal' => ($_SESSION['quantities'][$item['id']] ?? 1) * $item['price']
                ];
            }
            ?>
            <div class="cart-next-btn" style="margin-top:20px;">
                <a href="shopping-info.php">
                    <button class="order-btn">Next</button>
                </a>
            </div>
        </div>
    </section>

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
                <input type="email" placeholder="Enter your email">
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Food Delivery Website. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>
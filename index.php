<?php
session_start();
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

include_once "config/db.php";

$db = (new Database())->getConnection();

// Fetch all categories
$catStmt = $db->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all products (you can limit or filter by category later)
$productStmt = $db->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
$products = $productStmt->fetchAll(PDO::FETCH_ASSOC);

// Count items in cart
$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Delivery System</title>
    <link rel="stylesheet" href="styles.css">
    <script defer src="script.js"></script>
</head>

<body>
    <!-- Top Navigation -->
    <header class="top-nav">
        <div class="nav-left">
            <input type="text" placeholder="Search food..." class="search-box">
        </div>
        <div class="nav-center">
            <a href="#" class="nav-link active">Home</a>
            <a href="#">Restaurants</a>
            <a href="#">About us</a>
        </div>
        <div class="nav-right">
            <?php if (isset($_SESSION['user_name'])): ?>
            <span class="user-name"><a href="profile.php"><?= htmlspecialchars($_SESSION['user_name']) ?></a></span>
            <a href="?logout=true"><button class="nav-btn danger">Logout</button></a>
            <a href="cart.php" class="cart-container">
                <img src="images/cart-icon.svg" alt="Cart" class="cart-icon">
                <span class="cart-count" id="cart-counter"><?= $cartCount ?></span>
            </a>
            <?php else: ?>
            <a href="api/login.php"><button class="nav-btn">Login</button></a>
            <a href="api/register.php"><button class="nav-btn">Register</button></a>
            <a href="cart.php" class="cart-container">
                <img src="images/cart-icon.svg" alt="Cart" class="cart-icon">
                <span class="cart-count" id="cart-counter"><?= $cartCount ?></span>
            </a>
            <?php endif; ?>
        </div>

    </header>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-text">
            <h1>Get Delicious Food At Your Doorsteps</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
            <button class="order-btn">Order Now</button>
        </div>
        <div class="hero-image">
            <img src="images/burger.png" alt="Burger">
        </div>
    </section>
    <!-- Category Filter -->
    <section class="category">
        <h2>Choose from your favourite category</h2>
        <div class="category-icons">
            <button class="category-btn active" data-filter="all">All</button>
            <?php foreach ($categories as $cat): ?>
            <button class="category-btn" data-filter="<?= strtolower($cat['name']) ?>">
                <?= htmlspecialchars($cat['name']) ?>
            </button>
            <?php endforeach; ?>
        </div>

        <div class="category-items">
            <?php foreach ($products as $product): ?>
            <?php if ((int)$product['stock'] > 0): ?>
            <div class="food-link food-card" data-category="<?= strtolower($product['category_name']) ?>">
                <img src="uploads/<?= htmlspecialchars($product['image']) ?>"
                    alt="<?= htmlspecialchars($product['name']) ?>">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p><?= number_format($product['price'], 2) ?> RWF</p>
                <p class="stock-level">Stock: <?= (int)$product['stock'] ?> item(s)</p>
                <button class="add-cart-btn" data-id="<?= $product['id'] ?>">Add to Cart</button>
            </div>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>

    </section>
    <!-- Restaurants Near You -->
    <section class="nearby">
        <h2>Restaurants Near You</h2>
        <div class="restaurant-list">
            <div class="restaurant-card">
                <img src="images/resto1.jpg" alt="">
                <h3>Wimbo Dine & Fine</h3>
            </div>
            <div class="restaurant-card">
                <img src="images/resto2.jpg" alt="">
                <h3>Crisp Sub Meal</h3>
            </div>
        </div>
    </section>
    <!-- Testimonials -->
    <section class="testimonials">
        <h2>What Our Customers Say About Us</h2>
        <div class="testimonial-group">
            <div class="testimonial">
                <img src="images/tessy.jpeg" alt="Customer" class="avatar">
                <p>"Excellent service and amazing taste! Highly recommended."</p>
                <h4>Tessy IRAKOZE</h4>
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
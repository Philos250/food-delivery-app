<?php
session_start();

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['full_name'] = $_POST['full_name'];
    $_SESSION['phone'] = $_POST['phone'];
    $_SESSION['street'] = $_POST['street'];
    $_SESSION['district'] = $_POST['district'];
    $_SESSION['sector'] = $_POST['sector'];
    $_SESSION['cell'] = $_POST['cell'];

    // Redirect to payment page
    header("Location: payment.php");
    exit;
}

// Simulated user data (replace with DB query if needed)
$isLoggedIn = isset($_SESSION['user_name']);
$fullName = $isLoggedIn ? $_SESSION['user_name'] : '';
$phone = $isLoggedIn && isset($_SESSION['user_phone']) ? $_SESSION['user_phone'] : '';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Address - Food Delivery</title>
    <link rel="stylesheet" href="styles.css">
    <script src="script.js" defer></script>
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
            <?php if (isset($_SESSION['user_name'])): ?>
            <span class="user-name"><a href="profile.php"><?= htmlspecialchars($_SESSION['user_name']) ?></a></span>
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
            <div class="step">
                <a href="cart.php">
                    <span>1</span>
                    <p>Shopping Cart</p>
                </a>
            </div>
            <div class="step">
                <a href="shopping-info.php">
                    <span>2</span>
                    <p>Shopping Info</p>
                </a>
            </div>
            <div class="step active">
                <span>3</span>
                <p>Address</p>
            </div>
            <div class="step">
                <span>4</span>
                <p>Payment Method</p>
            </div>
        </div>
    </section>
    <!-- Address Form -->
    <section class="cart-section">
        <div class="cart-box">
            <form class="address-form" id="paymentForm" method="post">
                <div class="form-row">
                    <div class="form-group">
                        <label for="full_name">Name</label>
                        <input type="text" id="full_name" name="full_name" placeholder="Enter your fullname" value="<?= htmlspecialchars($fullName) ?>" <?= $isLoggedIn ? 'readonly' : '' ?> required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" placeholder="Enter your phone number" value="<?= htmlspecialchars($phone) ?>" <?= $isLoggedIn ? 'readonly' : '' ?> required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="street">Street <Address></Address></label>
                        <input type="text" id="street" name="street" placeholder="Enter street name like KN 254 St">
                    </div>
                    <div class="form-group">
                        <label for="district">District</label>
                        <input type="text" id="district" name="district" placeholder="Enter your district">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="sector">Sector</label>
                        <input type="text" id="sector" name="sector" placeholder="Enter your sector">
                    </div>
                    <div class="form-group">
                        <label for="cell">Cell</label>
                        <input type="text" id="cell" name="cell" placeholder="Enter your cell">
                    </div>
                </div>
                <div class="cart-next-btn">
                    <div class="cart-next-btn">
                        <button type="submit" class="order-btn">Next</button>
                    </div>
                </div>
            </form>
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
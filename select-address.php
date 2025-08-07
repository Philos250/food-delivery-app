<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Address - Food Delivery</title>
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
                <span>1</span>
                <p>Shopping Cart</p>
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
    <!-- Address Section -->
    <section class="cart-section">
        <div class="cart-box">
            <p class="add-address">+ Add new address</p>
            <div class="address-card">
                <label>
                    <input type="radio" name="address" checked>
                    <div class="address-details">
                        <strong>Anna Doe</strong>
                        <br>
                        Street: 1910 Hillside Street &nbsp;&nbsp; City: Mesa
                        <br>
                        State/province/area: Arizona &nbsp;&nbsp; Zip code: 85225
                        <br>
                        Phone number: 480-545-6917
                    </div>
                </label>
            </div>
            <div class="address-card">
                <label>
                    <input type="radio" name="address">
                    <div class="address-details">
                        <strong>Anna Doe</strong>
                        <br>
                        Street: 1910 Hillside Street &nbsp;&nbsp; City: Mesa
                        <br>
                        State/province/area: Arizona &nbsp;&nbsp; Zip code: 85225
                        <br>
                        Phone number: 480-545-6917
                    </div>
                </label>
            </div>
            <div class="address-card">
                <label>
                    <input type="radio" name="address">
                    <div class="address-details">
                        <strong>Anna Doe</strong>
                        <br>
                        Street: 1910 Hillside Street &nbsp;&nbsp; City: Mesa
                        <br>
                        State/province/area: Arizona &nbsp;&nbsp; Zip code: 85225
                        <br>
                        Phone number: 480-545-6917
                    </div>
                </label>
            </div>
            <div class="cart-next-btn">
                <a href="payment.php">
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
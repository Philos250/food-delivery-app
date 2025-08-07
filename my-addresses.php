<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Addresses - Food Delivery</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>

  <!-- Top Navigation -->
  <header class="top-nav">
    <div class="nav-left">
      <input type="text" placeholder="Search here..." class="search-box" />
    </div>
    <div class="nav-center">
      <a href="index.php" class="nav-link active">Home</a>
      <a href="#">Restaurants</a>
      <a href="#">About Us</a>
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

  <!-- Profile Layout -->
  <section class="profile-section">
    <div class="profile-sidebar">
      <ul>
        <li><a href="profile.php">My Profile</a></li>
        <li><a href="order-history.php">Order History</a></li>
        <li class="active"><a href="my-addresses.php">My Addresses</a></li>
      </ul>
    </div>

    <div class="profile-orders">
      <p class="add-address">+ Add new address</p>

      <!-- Address 1 -->
      <div class="address-card">
        <label>
          <input type="radio" name="address" checked />
          <div class="address-details">
            <strong>Anna Doe</strong><br />
            Street: 1910 Hillside Street &nbsp;&nbsp; City: Mesa<br />
            State/province/area: Arizona &nbsp;&nbsp; Zip code: 85225<br />
            Phone number: 480-545-6917
          </div>
        </label>
      </div>

      <!-- Address 2 -->
      <div class="address-card">
        <label>
          <input type="radio" name="address" />
          <div class="address-details">
            <strong>Anna Doe</strong><br />
            Street: 1910 Hillside Street &nbsp;&nbsp; City: Mesa<br />
            State/province/area: Arizona &nbsp;&nbsp; Zip code: 85225<br />
            Phone number: 480-545-6917
          </div>
        </label>
      </div>

      <!-- Address 3 -->
      <div class="address-card">
        <label>
          <input type="radio" name="address" />
          <div class="address-details">
            <strong>Anna Doe</strong><br />
            Street: 1910 Hillside Street &nbsp;&nbsp; City: Mesa<br />
            State/province/area: Arizona &nbsp;&nbsp; Zip code: 85225<br />
            Phone number: 480-545-6917
          </div>
        </label>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-columns">
      <div class="footer-col">
        <h4>Company</h4>
        <ul>
          <li><a href="#">About us</a></li>
          <li><a href="#">Blog</a></li>
          <li><a href="#">Contact us</a></li>
          <li><a href="#">Pricing</a></li>
          <li><a href="#">Testimonials</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Support</h4>
        <ul>
          <li><a href="#">Help center</a></li>
          <li><a href="#">Terms of service</a></li>
          <li><a href="#">Legal</a></li>
          <li><a href="#">Privacy policy</a></li>
          <li><a href="#">Status</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Stay up to date</h4>
        <input type="email" placeholder="Your email address" />
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 Food Delivery Website. All rights reserved.</p>
    </div>
  </footer>

</body>
</html>
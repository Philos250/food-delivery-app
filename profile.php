<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once "config/db.php";

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: api/login.php");
    exit;
}

$db = (new Database())->getConnection();

// Fetch logged-in user details
$query = "SELECT * FROM users WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(":id", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';

    if (empty($name) || empty($phone) || empty($email)) {
        header("Location: profile.php?error=1");
        exit;
    }

    $update = $db->prepare("UPDATE users SET name = :name, phone = :phone, email = :email WHERE id = :id");
    $update->bindParam(":name", $name);
    $update->bindParam(":phone", $phone);
    $update->bindParam(":email", $email);
    $update->bindParam(":id", $_SESSION['user_id']);

    if ($update->execute()) {
        $_SESSION['user_name'] = $name; // update session
        header("Location: profile.php?success=1");
        exit;
    } else {
        header("Location: profile.php?error=2");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Food Delivery</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header class="top-nav">
        <div class="nav-left">
            <input type="text" placeholder="Search here..." class="search-box">
        </div>
        <div class="nav-center">
            <a href="index.php">Home</a>
            <a href="#">Restaurants</a>
            <a href="#">About Us</a>
        </div>
        <div class="nav-right">
            <span class="user-name"><?= htmlspecialchars($user['name']) ?></span>
            <a href="index.php?logout=true"><button class="nav-btn danger">Logout</button></a>
            <a href="cart.php" class="cart-container">
                <img src="images/cart-icon.svg" alt="Cart" class="cart-icon">
                <span class="cart-count"><?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?></span>
            </a>
        </div>
    </header>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-msg">Profile updated successfully!</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="error-msg">Failed to update profile. Please try again.</div>
    <?php endif; ?>

    <section class="profile-section">
        <div class="profile-sidebar">
            <ul>
                <li class="active"><a href="profile.php">My Profile</a></li>
                <li><a href="order-history.php">Order History</a></li>
                <!-- <li><a href="my-addresses.php">My Addresses</a></li> -->
            </ul>
        </div>

        <div class="profile-form-box">
            <form class="profile-form" method="POST">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required />
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required />
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required />
                </div>

                <div class="form-actions">
                    <button type="reset" class="cancel-btn">Cancel</button>
                    <button type="submit" class="order-btn">Update</button>
                </div>
            </form>
        </div>
    </section>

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
                <input type="email" placeholder="Your email address">
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Food delivery website. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>

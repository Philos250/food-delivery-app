<?php
session_start();
include_once "../config/db.php";

// Ensure only logged-in users can access
if (!isset($_SESSION['user_id'])) {
  header("Location: ../api/login.php");
  exit;
}

// Fetch user data
$db = (new Database())->getConnection();
$query = "SELECT * FROM users WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(":id", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard - My Profile</title>
  <link rel="stylesheet" href="../styles.css" />
</head>

<?php if (isset($_GET['success'])): ?>
  <div class="success-msg">Profile updated successfully!</div>
<?php elseif (isset($_GET['error'])): ?>
  <div class="error-msg">Failed to update profile. Try again.</div>
<?php endif; ?>

<body>

  <!-- Admin Top Navigation -->
  <header class="top-nav">
    <div class="nav-left">
      <h2 style="color: #fff;">Super Admin Panel</h2>
    </div>
    <div class="nav-right">
      <span class="admin-name">Welcome, <?= htmlspecialchars($user['name']) ?></span>
      <a href="logout.php" class="logout-link">Logout</a>
    </div>
  </header>

  <!-- Admin Dashboard Section -->
  <section class="profile-section">
    <!-- Sidebar -->
    <div class="profile-sidebar">
      <ul>
        <li class="active"><a href="dashboard.php">My Profile</a></li>
        <li><a href="admin-products.php">Products</a></li>
        <li><a href="admin-orders.php">View Orders</a></li>
        <li><a href="admin-stock.php">View Stock</a></li>
        <li><a href="admin-add-admin.php">Add Admin</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </div>

    <!-- Profile Form -->
    <div class="profile-form-box">
      <form class="profile-form" method="post" action="update-profile.php">
        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" />
        </div>

        <div class="form-group">
          <label>Phone Number</label>
          <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" />
        </div>

        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" />
        </div>

        <div class="form-group">
          <label>Role</label>
          <input type="text" value="<?= htmlspecialchars($user['role']) ?>" disabled />
        </div>

        <div class="form-actions">
          <button type="reset" class="cancel-btn">Cancel</button>
          <button type="submit" class="order-btn">Update</button>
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
      <p>&copy; 2025 Food Delivery Dashboard. All rights reserved.</p>
    </div>
  </footer>

</body>
</html>

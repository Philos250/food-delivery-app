<!-- register.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register - Food Delivery</title>
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <section class="auth-section">
    <div class="auth-box">
      <h2>Register</h2>
      <form action="register_process.php" method="post" class="auth-form">
        <input type="text" name="name" placeholder="Full Name" required />
        <input type="email" name="email" placeholder="Email Address" required />
        <input type="text" name="phone" placeholder="Phone Number" />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit" class="order-btn">Register</button>
        <p class="form-alt-link">Already have an account? <a href="login.php">Login</a></p>
      </form>
    </div>
  </section>
</body>
</html>

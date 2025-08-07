<!-- login.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Food Delivery</title>
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <section class="auth-section">
    <div class="auth-box">
      <h2>Login</h2>
      <form action="login_process.php" method="post" class="auth-form">
        <input type="email" name="email" placeholder="Email Address" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit" class="order-btn">Login</button>
        <p class="form-alt-link">Don't have an account? <a href="register.php">Register</a></p>
      </form>
    </div>
  </section>
</body>
</html>
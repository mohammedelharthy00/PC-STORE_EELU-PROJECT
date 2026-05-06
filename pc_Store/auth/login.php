<?php
session_start();
$errors = $_SESSION['error'] ?? [];
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title> Login</title>
  <link rel="stylesheet" href="login.css">
</head>

<body>

  <div class="page-wrapper">



    <!-- Form Card -->
    <div class="form-card">
          <div class="hero">
      <div class="hero-text">
        <h1 class="hero-title">Welcome Back</h1>
        <p class="hero-desc">Login to your account and continue<br>shopping the best tech.</p>
      </div>
    </div>

      <?php if (!empty($errors) && is_array($errors)): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border: 1px solid #f5c6cb; border-radius: 5px; margin-bottom: 20px;">
          <ul style="margin: 0;">
            <?php foreach ($errors as $error): ?>
              <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <!-- Email Address -->
      <form action="../handelers/handel_login.php" method="post">
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <div class="input-wrapper">

            <input type="email" name="email" class="form-input" placeholder="Enter your email">
          </div>
        </div>

        <!-- Password -->
        <div class="form-group">
          <label class="form-label">Password</label>
          <div class="input-wrapper">

            <input type="password" name="password" class="form-input" placeholder="Enter your password">

          </div>
        </div>
        <button type="submit" class="btn-primary">Login</button>

      </form>

      <div class="header-right">
        <span class="header-text">Don't have an account?</span>
        <a href="register.php" class="header-link">Register</a>
      </div>
    </div>

    <div class="footer">
      <div class="footer-item">

        <div class="footer-text">
          <span class="footer-title">Secure Shopping</span>
          <span class="footer-sub">Your data is protected</span>
        </div>
      </div>
      <div class="footer-item">

        <div class="footer-text">
          <span class="footer-title">Best Prices</span>
          <span class="footer-sub">Top deals &amp; offers</span>
        </div>
      </div>
      <div class="footer-item">

        <div class="footer-text">
          <span class="footer-title">Fast Delivery</span>
          <span class="footer-sub">Quick &amp; reliable</span>
        </div>
      </div>
    </div>

  </div>

</body>

</html>
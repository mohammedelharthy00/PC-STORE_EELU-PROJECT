<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title> Create Account</title>
  <link rel="stylesheet" href="register.css">
</head>

<body>

  <div class="page-wrapper">
    <!-- Hero Section -->

    <!-- Form Card -->
    <form action="../handelers/handel_register.php" method="post">
      <div class="form-card">
            <div class="hero">
      <div class="hero-text">
        <h1 class="hero-title">Create Account</h1>
        <p class="hero-desc">Join Our Zone and explore the best<br>laptops &amp; PC accessories.</p>
      </div>
    </div>

        <?php if (isset($_SESSION['error']) && is_array($_SESSION['error'])): ?>
          <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border: 1px solid #f5c6cb; border-radius: 5px; margin-bottom: 20px;">
            <ul style="margin: 0;">
              <?php foreach ($_SESSION['error'] as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php
          unset($_SESSION['error']);
        endif;  ?>

        <!-- Row: Full Name + Username -->
        <div class="form-row-two">
          <div class="form-group">
            <label class="form-label">User Name</label>
            <div class="input-wrapper">
              <input type="text" name="name" class="form-input" placeholder="Choose a username">
            </div>
          </div>
        </div>

        <!-- Email Address -->
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <div class="input-wrapper">

            <input type="email" name="email"  class="form-input" placeholder="Enter your email">
          </div>
        </div>

        <!-- Password -->
        <div class="form-group">
          <label class="form-label">Password</label>
          <div class="input-wrapper">

            <input type="password" name="password" class="form-input" placeholder="Create a password">

          </div>
        </div>
        <button type="submit" class="btn-primary">Create Account</button>
    </form>
      <div class="header-right">
        <span class="header-text">Have an account?</span>
        <a href="login.php" class="header-link">Login</a>
      </div>

    <!-- Social Buttons -->
  </div>

  <!-- Footer -->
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
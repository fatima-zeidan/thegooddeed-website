<?php
session_start();
if (isset($_GET['error']) && $_GET['error'] == 1) {
    echo "<script>alert('Wrong password or email');</script>";
}
if (isset($_GET['error']) && $_GET['error'] == 3) {
    echo "<script>alert('Please verify your email before logging in. Check your inbox for the confirmation link.');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — The Good Deed Organization</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="ds ds-body">

<?php $navPrefix = ""; require "inc/site_header.php"; ?>

<section class="hero-split">
  <div class="hero-text-panel">
    <div class="hero-text-card reveal" style="max-width:420px;">
      <span class="eyebrow">Welcome Back</span>
      <h1 style="font-size:2.4rem;">Log In</h1>
      <form id="login-form" action="login_action.php" method="post" style="margin-top:20px;">
        <?php require "inc/csrf.php"; csrf_field(); ?>
        <div class="ds-field">
          <label for="txtEmail">Email</label>
          <input type="text" id="txtEmail" name="txtEmail" required>
        </div>
        <div class="ds-field">
          <label for="txtPassword">Password</label>
          <input type="password" id="txtPassword" name="txtPassword" required>
        </div>
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:20px;">
          <input type="checkbox" id="remember-me" style="width:auto;">
          <label for="remember-me" style="font-weight:400; margin:0;">Remember Me</label>
        </div>
        <button type="submit" class="pill-btn pill-btn-ink ds-submit-btn">Login</button>
      </form>
      <p style="text-align:center; margin-top:18px; color:#556;">Don't have an account? <a href="signup.php" style="color:var(--blue); font-weight:600;">Sign up</a></p>
      <?php if (isset($_GET['error']) && $_GET['error'] == 3): ?>
        <p style="text-align:center; margin-top:8px;">
          Didn't get the email? <a href="resend_verification_action.php?email=<?php echo urlencode($_GET['email'] ?? ''); ?>" style="color:var(--blue); font-weight:600;">Resend confirmation link</a>
        </p>
      <?php endif; ?>
    </div>
  </div>
  <div class="hero-image-panel">
    <img src="img/medium-shot-volunteers-with-equipment_23-2149181979.jpg" alt="Volunteers ready to help">
  </div>
</section>

<?php $navPrefix = ""; require "inc/site_footer.php"; ?>

<script src="scroll-reveal.js"></script>
<script src="script.js"></script>
</body>
</html>

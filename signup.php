<?php
session_start();
require "inc/csrf.php";
if (isset($_GET['error']) && $_GET['error'] == 'email') {
    echo "<script>alert('Please enter a valid Gmail address.');</script>";
}
if (isset($_GET['error']) && $_GET['error'] == 'birthdate') {
    echo "<script>alert('You must be at least 12 years old, and the date cannot be in the future.');</script>";
}
if (isset($_GET['error']) && $_GET['error'] == 'duplicate') {
    echo "<script>alert('An account with this email already exists. Please log in instead.');</script>";
}
require "inc/validation.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up — The Good Deed Organization</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="ds ds-body">

<?php $navPrefix = ""; require "inc/site_header.php"; ?>

<section class="hero-split reverse">
  <div class="hero-image-panel">
    <img src="img/people-cleaning-garbage-from-nature_23-2149121334.jpg" alt="Join our volunteer community">
  </div>
  <div class="hero-text-panel">
    <div class="hero-text-card reveal" style="max-width:440px;">
      <span class="eyebrow">Join Us</span>
      <h1 style="font-size:2.4rem;">Sign Up</h1>
      <form id="signup-form" action="signup_action.php" method="post" style="margin-top:20px;">
      <?php echo csrf_field(); ?>
        <div class="ds-field">
          <label for="txtfullName">Full Name</label>
          <input type="text" id="txtfullName" name="txtfullName" required>
        </div>
        <div class="ds-field">
          <label for="txtEmail">Email</label>
          <input type="email" id="txtEmail" name="txtEmail" pattern="[a-zA-Z0-9._%+-]+@gmail\.com" title="Please enter a valid Gmail address (e.g. yourname@gmail.com)" required>
        </div>
        <div class="ds-field">
          <label for="txtPassword">Password</label>
          <input type="password" id="txtPassword" name="txtPassword" required>
        </div>
        <div class="ds-field">
          <label for="txtGender">Gender</label>
          <select id="txtGender" name="txtGender" required>
            <option value="">Select Gender</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
          </select>
        </div>
        <div class="ds-field">
          <label for="txtBirthdate">Birth Date</label>
          <input type="date" id="txtBirthdate" name="txtBirthdate" max="<?php echo maxBirthdateForForm(); ?>" required>
        </div>
        <button type="submit" class="pill-btn pill-btn-ink ds-submit-btn">Sign Up</button>
      </form>
      <p style="text-align:center; margin-top:18px; color:#556;">Already have an account? <a href="login.php" style="color:var(--blue); font-weight:600;">Log in</a></p>
    </div>
  </div>
</section>

<?php $navPrefix = ""; require "inc/site_footer.php"; ?>

<script src="scroll-reveal.js"></script>
<script src="script.js"></script>
</body>
</html>

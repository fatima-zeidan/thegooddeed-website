<?php
session_start();
require "inc/csrf.php";
require "inc/require_admin.php";
if (isset($_GET['success']) && $_GET['success'] == '1') {
    echo "<script>alert('New admin added successfully!');</script>";
}
if (isset($_GET['error']) && $_GET['error'] == 'db') {
    echo "<script>alert('Something went wrong submitting the form. Please try again.');</script>";
}
?>
<html lang="en">
<head>
    <title>Add Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="ds ds-body">

<?php $navPrefix = ""; require "inc/site_header_admin.php"; ?>

<div class="ds-narrow-wrap">
  <div class="ds-form-card">
    <h2>Add a New Admin</h2>
    <p class="form-sub">Grants full admin panel access to this email/password.</p>
    <form id="login-form" action="admin_action.php" method="post" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <div class="ds-field">
        <label for="txtEmail">Email</label>
        <input type="email" id="txtEmail" name="txtEmail" required>
      </div>
      <div class="ds-field">
        <label for="txtPassword">Password</label>
        <input type="password" id="txtPassword" name="txtPassword" required>
      </div>
      <button type="submit" class="pill-btn pill-btn-ink ds-submit-btn">Add Admin</button>
    </form>
  </div>
</div>

<?php $navPrefix = ""; require "inc/site_footer.php"; ?>

<script src="script.js"></script>
</body>
</html>

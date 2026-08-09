<?php
if (isset($_GET['error']) && $_GET['error'] == 'email') {
    echo "<script>alert('Please enter a valid Gmail address.');</script>";
}
require "inc/config.php";
session_start();
require "inc/csrf.php";
if (isset($_GET['success']) && $_GET['success'] == '1') {
    echo "<script>alert('Thanks for sharing your feedback!');</script>";
}
if (isset($_GET['error']) && $_GET['error'] == 'db') {
    echo "<script>alert('Something went wrong submitting the form. Please try again.');</script>";
}
require "inc/current_member.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Experience — The Good Deed Organization</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="ds ds-body">

<?php $navPrefix = ""; require "inc/site_header.php"; ?>

<section class="statement-band reveal">
  <div class="statement-inner">
    <span class="eyebrow">Tell Us About It</span>
    <h1 style="font-size:clamp(2.2rem,4vw,3.2rem);">Your Experience</h1>
    <p>Tell us about your experience with The Good Deed — we'd love to hear from you.</p>
  </div>
</section>

<div class="ds-narrow-wrap">
  <div class="ds-form-card reveal" style="margin-top:60px;">
    <h2>Feedback</h2>
    <form action="addexperience_action.php" method="post">
      <?php echo csrf_field(); ?>
      <div class="ds-field">
        <label>Full Name</label>
        <input type="text" name="txtFullName" value="<?php echo autofill($currentMember, 'db_fullName'); ?>" required>
      </div>
      <div class="ds-field">
        <label>Email</label>
        <input type="email" name="txtEmail" pattern="[a-zA-Z0-9._%+-]+@gmail\.com" title="Please enter a valid Gmail address (e.g. yourname@gmail.com)" value="<?php echo autofill($currentMember, 'db_email'); ?>" required>
      </div>
      <div class="ds-field">
        <label>Date</label>
        <input type="date" name="txtDate" required>
      </div>
      <div class="ds-field">
        <label>Your Experience</label>
        <textarea name="txtFeedback" rows="4" required></textarea>
      </div>
      <button type="submit" class="pill-btn pill-btn-ink ds-submit-btn">Send</button>
    </form>
    <p style="text-align:center; margin-top:16px;"><a href="readFeedback.php" style="color:var(--blue); font-weight:600; text-decoration:none;">View Reviews</a></p>
  </div>
</div>

<?php $navPrefix = ""; require "inc/site_footer.php"; ?>

<script src="scroll-reveal.js"></script>
<script src="script.js"></script>
</body>
</html>

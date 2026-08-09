<?php
if (isset($_GET['error']) && $_GET['error'] == 'email') {
    echo "<script>alert('Please enter a valid Gmail address.');</script>";
}
require "inc/config.php";
session_start();
require "inc/csrf.php";
if (isset($_GET['success']) && $_GET['success'] == '1') {
    echo "<script>alert('Your message has been sent successfully!');</script>";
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
  <title>Contact Us — The Good Deed Organization</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="ds ds-body">

<?php $navPrefix = ""; require "inc/site_header.php"; ?>

<section class="hero-split">
  <div class="hero-text-panel">
    <div class="hero-text-card reveal" style="max-width:100%;">
      <span class="eyebrow">Get In Touch</span>
      <h1 style="font-size:clamp(2.2rem,4vw,3rem);">We'd Love to Hear From You</h1>
      <p style="margin-bottom:8px;">Questions about volunteering, donating, or our programs? Reach out any time.</p>
      <div style="display:flex; flex-direction:column; gap:16px; margin-top:22px;">
        <div style="display:flex; gap:14px; align-items:flex-start;">
          <i class="fa-solid fa-location-dot" style="color:var(--blue); font-size:18px; margin-top:3px;"></i>
          <div><strong>Address</strong><br><span style="color:#556;">Saida, Lebanon</span></div>
        </div>
        <div style="display:flex; gap:14px; align-items:flex-start;">
          <i class="fa-solid fa-phone" style="color:var(--blue); font-size:18px; margin-top:3px;"></i>
          <div><strong>Phone</strong><br><span style="color:#556;">+961 71-123123</span></div>
        </div>
        <div style="display:flex; gap:14px; align-items:flex-start;">
          <i class="fa-solid fa-envelope" style="color:var(--blue); font-size:18px; margin-top:3px;"></i>
          <div><strong>Email</strong><br><span style="color:#556;">thegooddeedorg@gmail.com</span></div>
        </div>
        <div style="display:flex; gap:14px; align-items:flex-start;">
          <i class="fa-brands fa-instagram" style="color:var(--blue); font-size:18px; margin-top:3px;"></i>
          <div><strong>Instagram</strong><br><span style="color:#556;">Message us anytime</span></div>
        </div>
      </div>
    </div>
  </div>
  <div class="hero-image-panel">
    <img src="img/volunteers.jpg" alt="Our volunteers">
  </div>
</section>

<div class="ds-narrow-wrap">
  <div class="ds-form-card reveal">
    <h2>Send a Message</h2>
    <p class="form-sub">We'll get back to you as soon as we can.</p>
    <form action="contact_action.php" method="post">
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
        <label>Message</label>
        <textarea name="txtMessage" rows="4" required></textarea>
      </div>
      <button type="submit" class="pill-btn pill-btn-ink ds-submit-btn">Send Message</button>
    </form>
  </div>
</div>

<?php $navPrefix = ""; require "inc/site_footer.php"; ?>

<script src="scroll-reveal.js"></script>
<script src="script.js"></script>
</body>
</html>

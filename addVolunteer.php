<?php
if (isset($_GET['error']) && $_GET['error'] == 'email') {
    echo "<script>alert('Please enter a valid Gmail address.');</script>";
}
if (isset($_GET['error']) && $_GET['error'] == 'birthdate') {
    echo "<script>alert('You must be at least 12 years old, and the date cannot be in the future.');</script>";
}
require "inc/config.php";
session_start();
require "inc/csrf.php";
if (isset($_GET['success']) && $_GET['success'] == '1') {
    echo "<script>alert('You are all set! Thanks for signing up to volunteer.');</script>";
}
if (isset($_GET['error']) && $_GET['error'] == 'db') {
    echo "<script>alert('Something went wrong submitting the form. Please try again.');</script>";
}
require "inc/current_member.php";
require "inc/validation.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Become a Volunteer — The Good Deed Organization</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="phone-widget.css">
</head>
<body class="ds ds-body">

<?php $navPrefix = ""; require "inc/site_header.php"; ?>

<section class="hero-split">
  <div class="hero-text-panel">
    <div class="hero-text-card" style="max-width:100%;">
      <span class="eyebrow">Get Involved</span>
      <h1 style="font-size:clamp(2rem,3.6vw,2.8rem);">Become a Volunteer</h1>
      <p>Join The Good Deed community and help however you're needed most, whenever you're ready.</p>
    </div>
  </div>
  <div class="hero-image-panel">
    <img src="img/group-happy-diverse-volunteers_53876-13552.jpg" alt="A group of happy diverse volunteers">
  </div>
</section>

<div class="ds-narrow-wrap">
  <div class="ds-form-card reveal">
    <h2>Sign Up to Volunteer</h2>
    <p class="form-sub">Fill in your details and we'll be in touch.</p>
    <form action="addVolunteer_action.php" method="post">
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
        <label>Phone Number</label>
        <div class="phone-widget">
          <select class="phone-country"></select>
          <input type="tel" class="phone-number" placeholder="71 123 456" pattern="[0-9 ]{6,15}" title="Numbers only" required>
        </div>
        <input type="hidden" name="txtPhone">
      </div>

      <div class="ds-field">
        <label>Birth Date</label>
        <input type="date" name="txtDateOfBirth" value="<?php echo autofill($currentMember, 'db_birthdate'); ?>" max="<?php echo maxBirthdateForForm(); ?>" required>
      </div>

      <div class="ds-field">
        <label>Address</label>
        <input type="text" name="txtAddress" placeholder="Enter address">
      </div>

      <div class="ds-field">
        <label>Gender</label>
        <div class="ds-gender-row">
          <label><input type="radio" name="txtGender" value="male" <?php echo (!$currentMember || ($currentMember['db_gender'] ?? '') !== 'female') ? 'checked' : ''; ?>> Male</label>
          <label><input type="radio" name="txtGender" value="female" <?php echo ($currentMember && ($currentMember['db_gender'] ?? '') === 'female') ? 'checked' : ''; ?>> Female</label>
        </div>
      </div>

      <button type="submit" class="pill-btn pill-btn-ink ds-submit-btn">Submit</button>
    </form>
    <p style="text-align:center; margin-top:16px;"><a href="readVolunteers.php" style="color:var(--blue); font-weight:600; text-decoration:none;">👀 Meet our other volunteers</a></p>
  </div>
</div>

<?php $navPrefix = ""; require "inc/site_footer.php"; ?>

<script src="scroll-reveal.js"></script>
<script src="phone-widget.js"></script>
<script src="script.js"></script>
</body>
</html>

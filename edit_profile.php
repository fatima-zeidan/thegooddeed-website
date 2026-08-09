<?php
session_start();
require "inc/csrf.php";
if(!isset($_SESSION['user']))
{
    header("location:login.php?error=2");
    exit;
}
require "inc/avatar_v2.php";

require "inc/config.php";
$myEmail = $_SESSION['user'];

$stmt = mysqli_prepare($con, "SELECT * FROM members WHERE db_email = ?");
mysqli_stmt_bind_param($stmt, "s", $myEmail);
mysqli_stmt_execute($stmt);
$member = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$member) {
    header("location:profile.php");
    exit;
}

if (isset($_GET['error']) && $_GET['error'] == 'filetype') {
    echo "<script>alert('Please upload an image file (jpg, png, gif, or webp).');</script>";
}
if (isset($_GET['error']) && $_GET['error'] == 'filesize') {
    echo "<script>alert('That image is too large. Please upload something under 8MB.');</script>";
}
?>
<html lang="en">
<head>
    <title>Edit Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="instagram.css">
</head>
<body class="ds ds-body">

<?php $navPrefix = ""; require "inc/site_header.php"; ?>

<div class="ig-wrap">
  <h1 class="ig-page-title" style="font-family:var(--font-display);">Edit Profile</h1>

  <div class="ig-form-card">
    <div style="text-align:center;margin-bottom:10px;">
      <?php echo renderAvatar($member['db_avatar'], $member['db_fullName'], "avatars/", 90); ?>
    </div>

    <form action="edit_profile_action.php" method="post" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <label for="txtAvatar">Profile Photo</label>
      <input type="file" id="txtAvatar" name="txtAvatar" accept="image/png, image/jpeg, image/gif, image/webp">

      <?php if (!empty($member['db_avatar'])): ?>
      <label style="display:flex;align-items:center;gap:8px;font-weight:400;margin-top:10px;">
        <input type="checkbox" name="removeAvatar" value="1" style="width:auto;">
        Remove current photo
      </label>
      <?php endif; ?>

      <label for="txtBio">Bio</label>
      <textarea id="txtBio" name="txtBio" rows="4" placeholder="Tell people a bit about yourself..."><?php echo htmlspecialchars($member['db_bio'] ?? ''); ?></textarea>

      <button type="submit" class="pill-btn pill-btn-ink" style="width:100%; margin-top:20px;">Save Changes</button>
    </form>
  </div>

  <p style="text-align:center;margin-top:24px;">
    <a href="profile.php" style="color:var(--blue);font-weight:600;">← Back to my profile</a>
  </p>
</div>

<?php $navPrefix = ""; require "inc/site_footer.php"; ?>

<script src="scroll-reveal.js"></script>
<script src="script.js"></script>
</body>
</html>

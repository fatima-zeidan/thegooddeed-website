<?php
session_start();
require "inc/avatar_v2.php";

require "inc/config.php";

// Match volunteers to member accounts by email to link to their profile
$sql = "SELECT volunteers.*, members.db_avatar AS memberAvatar, members.db_email AS memberEmail
        FROM volunteers
        LEFT JOIN members ON volunteers.db_email = members.db_email
        ORDER BY volunteers.db_id DESC";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<html lang="en">
<head>
    <title>Our Volunteers</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="signup.css">
    <link rel="stylesheet" href="instagram.css">
</head>

<body class="ds ds-body">
<div id="preloader"></div>

<?php $navPrefix = ""; require "inc/site_header.php"; ?>

<div class="ig-wrap">
  <h1 class="ig-page-title">Our Volunteers</h1>
  <p style="text-align:center;color:#666;margin-bottom:24px;">Meet the people giving their time to help our community.</p>

  <div class="volunteer-grid">
    <?php $hasAny = false; while ($row = mysqli_fetch_assoc($result)):
      $hasAny = true;
      $isMember = !empty($row['memberEmail']);
      $profileUrl = "profile.php?email=" . urlencode($row['memberEmail'] ?? '');
    ?>
    <div class="volunteer-card">
      <?php if ($isMember): ?><a href="<?php echo htmlspecialchars($profileUrl); ?>"><?php endif; ?>
        <?php echo renderAvatar($row['memberAvatar'] ?? null, $row['db_fullName'], "avatars/", 64); ?>
      <?php if ($isMember): ?></a><?php endif; ?>
      <div class="volunteer-name">
        <?php if ($isMember): ?>
          <a href="<?php echo htmlspecialchars($profileUrl); ?>"><?php echo htmlspecialchars($row['db_fullName']); ?></a>
        <?php else: ?>
          <?php echo htmlspecialchars($row['db_fullName']); ?>
        <?php endif; ?>
      </div>
      <div class="volunteer-meta"><?php echo htmlspecialchars(date("M j, Y", strtotime($row['db_dateOfBirth']))); ?></div>
    </div>
    <?php endwhile; ?>
  </div>

  <?php if (!$hasAny): ?>
    <p class="profile-empty">No volunteers have signed up yet. <a href="addVolunteer.php">Be the first!</a></p>
  <?php endif; ?>
</div>

<style>
.volunteer-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
  gap: 18px;
}
.volunteer-card {
  background: #fff;
  border: 1px solid #dbdbdb;
  border-radius: 12px;
  padding: 20px 12px;
  text-align: center;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.volunteer-card .avatar-img,
.volunteer-card .avatar-initials {
  margin: 0 auto 10px;
}
.volunteer-name {
  font-weight: 600;
  color: var(--primary);
  margin-bottom: 4px;
}
.volunteer-name a {
  color: var(--primary);
  text-decoration: none;
}
.volunteer-name a:hover {
  color: var(--blue);
}
.volunteer-meta {
  font-size: 12px;
  color: #8e8e8e;
}
@media (max-width: 480px) {
  .volunteer-grid { grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 12px; }
}
</style>

<footer>
 <div class="footerContainer">
  <div class="socialIcons">
    <a href=""><i class="fa-solid fa-phone"></i></a>
    <a href="mailto:thegooddeedorg@gmail.com"><i class="fa-solid fa-envelope"></i></a>
    <a href="https://www.instagram.com/thegooddeedorg/profilecard/?igsh=MTkxa2JpYm1iY3Rycg=="><i class="fa-brands fa-square-instagram"></i></a>
  </div>
  <div class="footerNav">
    <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>
  </div>
 </div>
 <div class="footerBottom">
  <p>Empowering change, one good deed at a time.</p>
 </div>
</footer>

<script src="scroll-reveal.js"></script>
<script src="script.js"></script>
</body>
</html>

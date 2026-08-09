<?php
session_start();
require "inc/avatar_v2.php";

require "inc/config.php";

// Match feedback to member accounts (by email) for an avatar + profile link
$sql = "SELECT feedback.*, members.db_avatar AS memberAvatar, members.db_email AS memberEmail
        FROM feedback
        LEFT JOIN members ON feedback.db_email = members.db_email
        ORDER BY feedback.db_date DESC, feedback.db_id DESC";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<html lang="en">
<head>
    <title>Reviews</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="signup.css">
    <link rel="stylesheet" href="instagram.css">
</head>

<body class="ds ds-body">
<div id="preloader"></div>

<?php $navPrefix = ""; require "inc/site_header.php"; ?>

<div class="ig-wrap">
  <h1 class="ig-page-title">What People Are Saying</h1>
  <p style="text-align:center;color:#666;margin-bottom:24px;">Real reviews from our volunteers and community members.</p>

  <?php $hasAny = false; while ($row = mysqli_fetch_assoc($result)):
    $hasAny = true;
    $isMember = !empty($row['memberEmail']);
    $profileUrl = "profile.php?email=" . urlencode($row['memberEmail'] ?? '');
    $timeAgo = $row['db_date'] ? date("M j, Y", strtotime($row['db_date'])) : "";
  ?>
  <div class="ig-card">
    <div class="ig-card-header">
      <?php if ($isMember): ?><a href="<?php echo htmlspecialchars($profileUrl); ?>"><?php endif; ?>
        <?php echo renderAvatar($row['memberAvatar'] ?? null, $row['db_fullName'], "avatars/", 40); ?>
      <?php if ($isMember): ?></a><?php endif; ?>
      <div class="ig-meta">
        <?php if ($isMember): ?>
          <a class="ig-name" href="<?php echo htmlspecialchars($profileUrl); ?>"><?php echo htmlspecialchars($row['db_fullName']); ?></a>
        <?php else: ?>
          <span class="ig-name"><?php echo htmlspecialchars($row['db_fullName']); ?></span>
        <?php endif; ?>
        <span class="ig-time"><?php echo htmlspecialchars($timeAgo); ?></span>
      </div>
    </div>
    <div class="ig-caption" style="padding-top:12px;">
      <?php echo nl2br(htmlspecialchars($row['db_feedback'])); ?>
    </div>
  </div>
  <?php endwhile; ?>

  <?php if (!$hasAny): ?>
    <p class="profile-empty">No reviews yet. <a href="addexperience.php">Share your experience!</a></p>
  <?php endif; ?>
</div>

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

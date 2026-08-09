<?php
// Expects $navPrefix to be set before including, and session_start() already run.
$loggedIn = isset($_SESSION['user']);
?>
<link rel="stylesheet" href="<?php echo $navPrefix; ?>design-system.css">
<header class="site-header ds">
  <div class="site-header-inner">
    <a href="<?php echo $navPrefix; ?>index.php" class="site-logo">
      <span class="logo-mark">TGD</span>
      The Good Deed
    </a>
    <ul class="site-nav-links">
      <li><a href="<?php echo $navPrefix; ?>index.php">Home</a></li>
      <li><a href="<?php echo $navPrefix; ?>about.php">About</a></li>
      <li><a href="<?php echo $navPrefix; ?>services.php">Services</a></li>
      <li><a href="<?php echo $navPrefix; ?>contact.php">Contact</a></li>
      <li><a href="<?php echo $navPrefix; ?>makeblog/viewBlog.php">Blog</a></li>
      <?php if ($loggedIn): ?>
      <li><a href="<?php echo $navPrefix; ?>profile.php">Profile</a></li>
      <?php endif; ?>
      <li><a href="<?php echo $navPrefix; ?>addVolunteer.php">Volunteer</a></li>
      <li><a href="<?php echo $navPrefix; ?>donate.php">Donate</a></li>
    </ul>
    <div class="site-nav-actions">
      <?php if ($loggedIn): ?>
        <a href="<?php echo $navPrefix; ?>logout.php" class="pill-btn pill-btn-yellow pill-btn-sm">Logout</a>
      <?php else: ?>
        <a href="<?php echo $navPrefix; ?>login.php" class="pill-btn pill-btn-yellow pill-btn-sm">Login</a>
      <?php endif; ?>
    </div>
    <button class="menu-toggle" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
  </div>
</header>

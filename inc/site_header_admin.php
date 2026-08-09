<link rel="stylesheet" href="<?php echo $navPrefix; ?>design-system.css">
<header class="site-header ds">
  <div class="site-header-inner">
    <a href="<?php echo $navPrefix; ?>index.php" class="site-logo">
      <span class="logo-mark">TGD</span>
      The Good Deed <span class="logo-sub">Admin</span>
    </a>
    <ul class="site-nav-links">
      <li><a href="<?php echo $navPrefix; ?>admin.php">Dashboard</a></li>
      <li><a href="<?php echo $navPrefix; ?>manageFeedback.php">Feedback</a></li>
      <li><a href="<?php echo $navPrefix; ?>managepayment.php">Payment</a></li>
      <li><a href="<?php echo $navPrefix; ?>manageBlog.php">Blog</a></li>
      <li><a href="<?php echo $navPrefix; ?>manageVolunteers.php">Volunteers</a></li>
      <li><a href="<?php echo $navPrefix; ?>addAdmin.php">Add Admin</a></li>
      <li><a href="<?php echo $navPrefix; ?>profile.php">Profile</a></li>
      <li><a href="<?php echo $navPrefix; ?>index.php">View Site</a></li>
    </ul>
    <div class="site-nav-actions">
      <a href="<?php echo $navPrefix; ?>logout.php" class="pill-btn pill-btn-yellow pill-btn-sm">Logout</a>
    </div>
    <button class="menu-toggle" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
  </div>
</header>

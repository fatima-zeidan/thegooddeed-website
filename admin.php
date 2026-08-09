<?php
require "inc/config.php";
session_start();
require "inc/require_admin.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="ds ds-body">

<?php $navPrefix = ""; require "inc/site_header_admin.php"; ?>

<div style="max-width:1240px; margin: 60px auto; padding: 0 28px;">
  <span class="eyebrow">Admin Panel</span>
  <h1 style="font-size:clamp(2rem,3.6vw,2.8rem); margin-bottom:8px;">Dashboard</h1>
  <p style="color:#556; margin-bottom:40px;">Manage feedback, payments, blog posts, volunteers, and admin accounts.</p>

  <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap:24px;">
    <?php
    $cards = [
      ["Edit Feedback", "img/collage-customer-experience-concept_23-2149367126.jpg", "manageFeedback.php", "View Feedback"],
      ["Edit Payment", "img/person-paying-with-its-credit-card_23-2149167258.jpg", "managepayment.php", "View Payment"],
      ["Edit Blogs", "img/kids-holding-their-hands-together_23-2148210534.jpg", "manageBlog.php", "View Blogs"],
      ["Edit Volunteers", "img/group-happy-diverse-volunteers_53876-13552.jpg", "manageVolunteers.php", "View Volunteers"],
      ["Edit Admins", "img/portrait-confident-businessman-black-suit-holding-clipboard-with-documents-showing-thumb-up-approval-praise-good-job-standing-against-white-background_1258-65172.jpg", "addAdmin.php", "View Admins"],
    ];
    foreach ($cards as $c) {
      echo '<div style="background:var(--paper); border-radius:16px; overflow:hidden; box-shadow:0 10px 30px rgba(0,45,98,0.08); transition:transform 0.2s ease;">
              <img src="' . htmlspecialchars($c[1]) . '" alt="" style="width:100%; height:190px; object-fit:cover; display:block;">
              <div style="padding:22px;">
                <h3 style="font-size:20px; margin-bottom:14px;">' . htmlspecialchars($c[0]) . '</h3>
                <a href="' . htmlspecialchars($c[2]) . '" class="pill-btn pill-btn-ink pill-btn-sm">' . htmlspecialchars($c[3]) . '</a>
              </div>
            </div>';
    }
    ?>
  </div>
</div>

<?php $navPrefix = ""; require "inc/site_footer.php"; ?>

<script src="script.js"></script>
</body>
</html>

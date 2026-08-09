<?php
require "inc/config.php";
session_start();
require "inc/require_admin.php";
?>
<html lang="en">
<head>
    <title>Feedback Details — Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="ds ds-body">

<?php $navPrefix = ""; require "inc/site_header_admin.php"; ?>

<div class="ds-narrow-wrap">
  <span class="eyebrow">Admin Panel</span>
  <h1 style="font-size:1.8rem; margin-bottom:24px;">Feedback Details</h1>

<?php
$feedbackID=$_GET['ID'] ?? '';
$stmt = mysqli_prepare($con, "SELECT * FROM feedback WHERE db_id = ?");
mysqli_stmt_bind_param($stmt, "i", $feedbackID);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
while($row=mysqli_fetch_assoc($result)){

    echo '<div class="ds-form-card" style="margin-bottom:20px;">
            <p style="font-size:17px; color:#334; line-height:1.6; margin-bottom:18px;">' . nl2br(htmlspecialchars($row['db_feedback'])) . '</p>
            <p style="font-weight:700; color:var(--ink); margin-bottom:2px;">' . htmlspecialchars($row['db_fullName']) . '</p>
            <p style="color:#667; font-size:14px; margin-bottom:2px;">' . htmlspecialchars($row['db_email']) . '</p>
            <p style="color:#667; font-size:14px; margin-bottom:18px;">' . htmlspecialchars($row['db_date']) . '</p>
            <a href="delete.php?ID=' . urlencode($row['db_id']) . '" class="pill-btn pill-btn-outline pill-btn-sm" onclick="return confirm(\'Delete this feedback?\');"><i class="fa-sharp fa-solid fa-trash"></i>&nbsp; Delete</a>
          </div>';
}
?>

</div>

<?php $navPrefix = ""; require "inc/site_footer.php"; ?>

<script src="script.js"></script>
</body>
</html>

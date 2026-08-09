<?php
require "inc/config.php";

$email = $_GET['email'] ?? '';
$token = $_GET['token'] ?? '';
$success = false;
$alreadyVerified = false;

if ($email && $token) {
    $stmt = mysqli_prepare($con, "SELECT db_verified, db_verify_token FROM members WHERE db_email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($row) {
        if ((int) $row['db_verified'] === 1) {
            $alreadyVerified = true;
            $success = true;
        } elseif (hash_equals((string) $row['db_verify_token'], $token)) {
            $update = mysqli_prepare($con, "UPDATE members SET db_verified = 1, db_verify_token = NULL WHERE db_email = ?");
            mysqli_stmt_bind_param($update, "s", $email);
            mysqli_stmt_execute($update);
            $success = true;
        }
    }
}
?>
<html lang="en">
<head>
    <title>Email Verification</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="signup.css">
</head>
<body>
<div id="main">
  <div class="wrap"><nav><ul class="nav-list"></ul></nav></div>
</div>

<div class="form-container">
  <div class="form-box" style="text-align:center;">
    <?php if ($success): ?>
      <h2><i class="fa-solid fa-circle-check" style="color:#43A047;"></i></h2>
      <h2><?php echo $alreadyVerified ? "Already verified" : "Email verified!"; ?></h2>
      <p style="margin:16px 0;color:#444;">
        <?php echo $alreadyVerified
            ? "This account was already confirmed. You can log in now."
            : "Your account is now active. You can log in now."; ?>
      </p>
      <a href="login.php"><button style="width:100%;">Go to Login</button></a>
    <?php else: ?>
      <h2><i class="fa-solid fa-circle-xmark" style="color:#E53935;"></i></h2>
      <h2>Invalid or expired link</h2>
      <p style="margin:16px 0;color:#444;">
        This verification link isn't valid. It may have already been used, or the link may be incomplete.
      </p>
      <a href="signup.php"><button style="width:100%;">Back to Sign Up</button></a>
    <?php endif; ?>
  </div>
</div>

<script src="script.js"></script>
</body>
</html>

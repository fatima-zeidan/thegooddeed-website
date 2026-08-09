<?php
$email = $_GET['email'] ?? '';
$mailSent = isset($_GET['sent']) && $_GET['sent'] == '1';
$isLocalhost = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1']);
$devLink = $_GET['devlink'] ?? '';
?>
<html lang="en">
<head>
    <title>Check Your Email</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="signup.css">
</head>
<body>
<div id="main">
  <div class="wrap">
    <nav><ul class="nav-list"></ul></nav>
  </div>
</div>

<div class="form-container">
  <div class="form-box" style="text-align:center;">
    <h2><i class="fa-regular fa-envelope" style="color:#039BE5;"></i></h2>
    <h2>Almost there!</h2>
    <p style="margin:16px 0;color:#444;">
      We've sent a confirmation link to <strong><?php echo htmlspecialchars($email); ?></strong>.
      Click the link in that email to activate your account before logging in.
    </p>

    <?php if (!$mailSent): ?>
      <p style="margin:16px 0;color:#b45309;font-size:13px;">
        We're having trouble sending emails right now. Please try again
        later, or contact us directly.
      </p>
    <?php endif; ?>

    <?php if ($isLocalhost && $devLink): ?>
      <div style="margin-top:20px;padding:14px;background:#f2f4f7;border-radius:8px;text-align:left;">
        <strong style="font-size:12px;color:#666;">DEBUG — LOCAL ONLY</strong>
        <p style="font-size:13px;margin-top:6px;">Verification link:</p>
        <a href="<?php echo htmlspecialchars($devLink); ?>" style="word-break:break-all;font-size:13px;"><?php echo htmlspecialchars($devLink); ?></a>
      </div>
    <?php endif; ?>

    <p style="margin-top:20px;"><a href="login.php">Back to login</a></p>
  </div>
</div>

<script src="script.js"></script>
</body>
</html>

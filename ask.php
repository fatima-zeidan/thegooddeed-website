<?php
require "inc/config.php";
session_start();
if(!isset($_SESSION['user']))
{
    header("location:login.php?error=2");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin or User — The Good Deed Organization</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="design-system.css">
    <style>
        body.ask-body {
            font-family: var(--font-body);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: var(--cream);
            background-image: radial-gradient(circle at 20% 20%, var(--pale-blue) 0%, transparent 45%),
                               radial-gradient(circle at 80% 80%, var(--pale-yellow) 0%, transparent 45%);
        }
        .ask-card {
            text-align: center;
            background: var(--paper);
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0,45,98,0.12);
            padding: 50px 44px;
            max-width: 420px;
            width: 100%;
        }
        .ask-card p { color: #556; margin-bottom: 28px; }
        .ask-actions { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
    </style>
</head>
<body class="ask-body">
    <div class="ask-card">
        <h1 class="ds-display" style="font-family: var(--font-display); color: var(--ink); font-size: 28px; margin-bottom: 10px;">Welcome back!</h1>
        <p>This account has both member and admin access. Where would you like to go?</p>
        <div class="ask-actions">
            <a href="admin.php" class="pill-btn pill-btn-ink">Enter as Admin</a>
            <a href="index.php" class="pill-btn pill-btn-yellow">Enter as User</a>
        </div>
    </div>
</body>
</html>

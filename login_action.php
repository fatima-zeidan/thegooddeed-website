<?php
require "inc/config.php";
session_start();
require "inc/csrf.php";
require "inc/auth.php";
csrf_verify_or_die("login.php");

$email=$_POST['txtEmail'];
$password=$_POST['txtPassword'];

$stmt = mysqli_prepare($con, "SELECT * FROM members WHERE db_email=?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$memberRow = mysqli_fetch_assoc($result);
$memberMatch = $memberRow && verifyPassword($password, $memberRow['db_password']);

$stmt2 = mysqli_prepare($con, "SELECT * FROM admins WHERE db_email=?");
mysqli_stmt_bind_param($stmt2, "s", $email);
mysqli_stmt_execute($stmt2);
$result2 = mysqli_stmt_get_result($stmt2);
$adminRow = mysqli_fetch_assoc($result2);
$isAdminMatch = $adminRow && verifyPassword($password, $adminRow['db_password']);

if ($memberMatch && isLegacyPlaintext($memberRow['db_password'])) {
    upgradeStoredPassword($con, 'members', $email, $password);
}
if ($isAdminMatch && isLegacyPlaintext($adminRow['db_password'])) {
    upgradeStoredPassword($con, 'admins', $email, $password);
}

if ($memberMatch && $isAdminMatch) {
    // Email/password matches both a member and an admin account -> let them choose
    session_regenerate_id(true);
    $_SESSION['user'] = $email;
    header("location:ask.php");
    exit;
}

if ($memberMatch) {
    if ((int) $memberRow['db_verified'] !== 1) {
        header("location:login.php?error=3&email=" . urlencode($email));
        exit;
    }
    session_regenerate_id(true);
    $_SESSION['user'] = $email;
    header("location:index.php");
    exit;
}

if ($isAdminMatch) {
    session_regenerate_id(true);
    $_SESSION['user'] = $email;
    header("location:admin.php");
    exit;
}

header("location:login.php?error=1");
exit;
?>

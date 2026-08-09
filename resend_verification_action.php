<?php
require "inc/config.php";
require "inc/mailer.php";

$email = $_GET['email'] ?? '';

$stmt = mysqli_prepare($con, "SELECT db_fullName, db_verified FROM members WHERE db_email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$row || (int) $row['db_verified'] === 1) {
    header("location:login.php");
    exit;
}

$token = bin2hex(random_bytes(16));
$update = mysqli_prepare($con, "UPDATE members SET db_verify_token = ? WHERE db_email = ?");
mysqli_stmt_bind_param($update, "ss", $token, $email);
mysqli_stmt_execute($update);

$mailSent = sendVerificationEmail($email, $row['db_fullName'], $token);
$link = buildVerifyLink($email, $token);

header("location:signup_success.php?email=" . urlencode($email) . "&sent=" . ($mailSent ? "1" : "0") . "&devlink=" . urlencode($link));
exit;

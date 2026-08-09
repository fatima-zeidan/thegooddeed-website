<?php
require "inc/config.php";
session_start();
require "inc/validation.php";
require "inc/mailer.php";
require "inc/csrf.php";
require "inc/auth.php";
csrf_verify_or_die("signup.php");

$fullName=$_POST['txtfullName'];
$email=$_POST['txtEmail'];

if (!isValidGmail($email)) {
    header("location:signup.php?error=email");
    exit;
}

$password=hashPassword($_POST['txtPassword']);
$gender=$_POST['txtGender'];
$birthdate=$_POST['txtBirthdate'];
if (!isValidBirthdate($birthdate)) {
    header("location:signup.php?error=birthdate");
    exit;
}


// Prevent duplicate accounts on the same email
$checkStmt = mysqli_prepare($con, "SELECT db_id FROM members WHERE db_email = ?");
mysqli_stmt_bind_param($checkStmt, "s", $email);
mysqli_stmt_execute($checkStmt);
if (mysqli_num_rows(mysqli_stmt_get_result($checkStmt)) > 0) {
    header("location:signup.php?error=duplicate");
    exit;
}

$token = bin2hex(random_bytes(16));

$stmt = mysqli_prepare($con, "INSERT INTO members(db_fullName,db_email,db_password,db_gender,db_birthdate,db_verified,db_verify_token)
                        VALUES(?,?,?,?,?,0,?)");
mysqli_stmt_bind_param($stmt, "ssssss", $fullName, $email, $password, $gender, $birthdate, $token);
mysqli_stmt_execute($stmt);

$mailSent = sendVerificationEmail($email, $fullName, $token);

$_SESSION_LINK = buildVerifyLink($email, $token);
header("location:signup_success.php?email=" . urlencode($email) . "&sent=" . ($mailSent ? "1" : "0") . "&devlink=" . urlencode($_SESSION_LINK));
exit;
?>

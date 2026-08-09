<?php
session_start();
require "inc/csrf.php";
csrf_verify_or_die("addexperience.php");
?>
<?php
require "inc/config.php";
require "inc/validation.php";

$fullname=$_POST['txtFullName'];
$email=$_POST['txtEmail'];

if (!isValidGmail($email)) {
    header("location:addexperience.php?error=email");
    exit;
}

$date=$_POST['txtDate'];
$feedback=$_POST['txtFeedback'];


$sql="INSERT INTO feedback(db_fullName,db_email,db_date,db_feedback) VALUES(?,?,?,?)";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $fullname, $email, $date, $feedback);

if (mysqli_stmt_execute($stmt)) {
    header("location:addexperience.php?success=1");
} else {
    header("location:addexperience.php?error=db");
}
exit;
?>

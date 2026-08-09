<?php
session_start();
require "inc/csrf.php";
csrf_verify_or_die("donate.php");
?>
<?php
require "inc/config.php";
require "inc/validation.php";

$fullname=$_POST['txtFullName'];
$email=$_POST['txtEmail'];

if (!isValidGmail($email)) {
    header("location:donate.php?error=email");
    exit;
}

$phone=$_POST['txtPhone'];
$payment=$_POST['txtPayment'];


$sql="INSERT INTO donate(db_fullName,db_email,db_phone,db_method) VALUES(?,?,?,?)";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $fullname, $email, $phone, $payment);

if (mysqli_stmt_execute($stmt)) {
    header("location:donate.php?success=1");
} else {
    header("location:donate.php?error=db");
}
exit;
?>
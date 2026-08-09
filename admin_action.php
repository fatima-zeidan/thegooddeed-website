<?php
session_start();
require "inc/require_admin.php";
require "inc/csrf.php";
require "inc/auth.php";
csrf_verify_or_die("addAdmin.php");
?>
<?php
$email=$_POST['txtEmail'];
$password=hashPassword($_POST['txtPassword']);

$sql="INSERT INTO admins(db_email,db_password) VALUES(?,?)";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "ss", $email, $password);

if (mysqli_stmt_execute($stmt)) {
    header("location:addAdmin.php?success=1");
} else {
    header("location:addAdmin.php?error=db");
}
exit;
?>

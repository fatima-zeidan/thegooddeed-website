<?php
session_start();
require "inc/require_admin.php";
require "inc/csrf.php";
csrf_verify_or_die("managepayment.php");
?>
<?php
require "inc/config.php";

$payment=$_POST['txtPayment'];

$sql="INSERT INTO payment(db_payment) VALUES(?)";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "s", $payment);

if (mysqli_stmt_execute($stmt)) {
    header("location:managepayment.php?success=1");
} else {
    header("location:managepayment.php?error=db");
}
exit;
?>
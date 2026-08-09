<?php
session_start();
require "inc/require_admin.php";
require "inc/csrf.php";
csrf_verify_get_or_die("manageVolunteers.php");
?>
<?php
$volunteerID = $_GET['ID'] ?? '';

$stmt = mysqli_prepare($con, "DELETE FROM volunteers WHERE db_id = ?");
mysqli_stmt_bind_param($stmt, "i", $volunteerID);
mysqli_stmt_execute($stmt);

header("Location:manageVolunteers.php");
exit;
?>

<?php
session_start();
require "inc/require_admin.php";
require "inc/csrf.php";
csrf_verify_get_or_die("manageFeedback.php");
?>
<?php
$feedbackID = $_GET['ID'] ?? '';

$stmt = mysqli_prepare($con, "DELETE FROM feedback WHERE db_id = ?");
mysqli_stmt_bind_param($stmt, "i", $feedbackID);
mysqli_stmt_execute($stmt);

header("Location:manageFeedback.php");
exit;
?>

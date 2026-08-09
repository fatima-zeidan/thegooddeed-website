<?php
session_start();
require "inc/require_admin.php";
require "inc/csrf.php";
csrf_verify_get_or_die("manageBlog.php");
?>
<?php
$imageID = $_GET['ID'] ?? '';

$stmt = mysqli_prepare($con, "DELETE FROM images WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $imageID);
mysqli_stmt_execute($stmt);

header("Location:manageBlog.php");
exit;
?>

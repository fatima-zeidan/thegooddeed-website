<?php
// Requires session_start() to already have run. Include this at the top
// of every admin-only page/action to verify the logged-in account is
// present in the admins table.
if (!isset($_SESSION['user'])) {
    header("location:login.php?error=2");
    exit;
}

if (!isset($con) || !$con) {
    require __DIR__ . "/config.php";
}

$__adminCheckStmt = mysqli_prepare($con, "SELECT db_id FROM admins WHERE db_email = ?");
mysqli_stmt_bind_param($__adminCheckStmt, "s", $_SESSION['user']);
mysqli_stmt_execute($__adminCheckStmt);
$__adminCheckResult = mysqli_stmt_get_result($__adminCheckStmt);

if (mysqli_num_rows($__adminCheckResult) === 0) {
    header("location:index.php?error=notadmin");
    exit;
}

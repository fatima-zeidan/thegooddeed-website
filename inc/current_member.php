<?php
// Requires $con (mysqli connection) and an active session to already exist.
// Sets $currentMember to an associative array of the logged-in member's row,
// or null if they're not a member (e.g. an admin account) or not logged in.
$currentMember = null;
if (isset($_SESSION['user']) && isset($con) && $con) {
    $stmt = mysqli_prepare($con, "SELECT * FROM members WHERE db_email = ?");
    mysqli_stmt_bind_param($stmt, "s", $_SESSION['user']);
    mysqli_stmt_execute($stmt);
    $currentMember = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function autofill($currentMember, $field) {
    return htmlspecialchars($currentMember[$field] ?? '');
}

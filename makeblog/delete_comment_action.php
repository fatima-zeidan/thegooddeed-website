<?php
session_start();
header('Content-Type: application/json');
require "../inc/config.php";
require "../inc/csrf.php";

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(["error" => "Not logged in"]);
    exit;
}
csrf_verify_or_die();

$commentId = isset($_POST['comment_id']) ? (int) $_POST['comment_id'] : 0;
$myEmail = $_SESSION['user'];

if ($commentId <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid comment"]);
    exit;
}

$stmt = mysqli_prepare($con, "SELECT post_id, member_email FROM comments WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $commentId);
mysqli_stmt_execute($stmt);
$comment = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$comment) {
    http_response_code(404);
    echo json_encode(["error" => "Comment not found"]);
    exit;
}

$isOwner = ($comment['member_email'] === $myEmail);
$isAdmin = false;
if (!$isOwner) {
    $adminStmt = mysqli_prepare($con, "SELECT db_id FROM admins WHERE db_email = ?");
    mysqli_stmt_bind_param($adminStmt, "s", $myEmail);
    mysqli_stmt_execute($adminStmt);
    $isAdmin = mysqli_num_rows(mysqli_stmt_get_result($adminStmt)) > 0;
}

if (!$isOwner && !$isAdmin) {
    http_response_code(403);
    echo json_encode(["error" => "Not authorized to delete this comment"]);
    exit;
}

$postId = (int) $comment['post_id'];

$del = mysqli_prepare($con, "DELETE FROM comments WHERE id = ?");
mysqli_stmt_bind_param($del, "i", $commentId);
mysqli_stmt_execute($del);

$countStmt = mysqli_prepare($con, "SELECT COUNT(*) AS c FROM comments WHERE post_id = ?");
mysqli_stmt_bind_param($countStmt, "i", $postId);
mysqli_stmt_execute($countStmt);
$count = mysqli_fetch_assoc(mysqli_stmt_get_result($countStmt))['c'];

echo json_encode(["success" => true, "count" => (int) $count]);

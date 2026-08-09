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

$postId = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
$myEmail = $_SESSION['user'];

if ($postId <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid post"]);
    exit;
}

$stmt = mysqli_prepare($con, "SELECT db_memberEmail, db_file FROM images WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $postId);
mysqli_stmt_execute($stmt);
$post = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$post) {
    http_response_code(404);
    echo json_encode(["error" => "Post not found"]);
    exit;
}

$isOwner = ($post['db_memberEmail'] === $myEmail);
$isAdmin = false;
if (!$isOwner) {
    $adminStmt = mysqli_prepare($con, "SELECT db_id FROM admins WHERE db_email = ?");
    mysqli_stmt_bind_param($adminStmt, "s", $myEmail);
    mysqli_stmt_execute($adminStmt);
    $isAdmin = mysqli_num_rows(mysqli_stmt_get_result($adminStmt)) > 0;
}

if (!$isOwner && !$isAdmin) {
    http_response_code(403);
    echo json_encode(["error" => "Not authorized to delete this post"]);
    exit;
}

if (!empty($post['db_file']) && file_exists("images/" . $post['db_file'])) {
    unlink("images/" . $post['db_file']);
}

$delComments = mysqli_prepare($con, "DELETE FROM comments WHERE post_id = ?");
mysqli_stmt_bind_param($delComments, "i", $postId);
mysqli_stmt_execute($delComments);

$delLikes = mysqli_prepare($con, "DELETE FROM likes WHERE post_id = ?");
mysqli_stmt_bind_param($delLikes, "i", $postId);
mysqli_stmt_execute($delLikes);

$delPost = mysqli_prepare($con, "DELETE FROM images WHERE id = ?");
mysqli_stmt_bind_param($delPost, "i", $postId);
mysqli_stmt_execute($delPost);

echo json_encode(["success" => true]);

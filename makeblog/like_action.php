<?php
session_start();
header('Content-Type: application/json');
require "../inc/csrf.php";

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(["error" => "Not logged in"]);
    exit;
}
csrf_verify_or_die();

require "../inc/config.php";
if (!$con) {
    http_response_code(500);
    echo json_encode(["error" => "Connection failed"]);
    exit;
}

$postId = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
$email = $_SESSION['user'];

if ($postId <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid post"]);
    exit;
}

$stmt = mysqli_prepare($con, "SELECT id FROM likes WHERE post_id = ? AND member_email = ?");
mysqli_stmt_bind_param($stmt, "is", $postId, $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    // already liked -> unlike
    $del = mysqli_prepare($con, "DELETE FROM likes WHERE post_id = ? AND member_email = ?");
    mysqli_stmt_bind_param($del, "is", $postId, $email);
    mysqli_stmt_execute($del);
    $liked = false;
} else {
    $ins = mysqli_prepare($con, "INSERT INTO likes (post_id, member_email) VALUES (?, ?)");
    mysqli_stmt_bind_param($ins, "is", $postId, $email);
    mysqli_stmt_execute($ins);
    $liked = true;
}

$countStmt = mysqli_prepare($con, "SELECT COUNT(*) AS c FROM likes WHERE post_id = ?");
mysqli_stmt_bind_param($countStmt, "i", $postId);
mysqli_stmt_execute($countStmt);
$countResult = mysqli_stmt_get_result($countStmt);
$count = mysqli_fetch_assoc($countResult)['c'];

// keep images.db_likes roughly in sync for convenience/back-compat
$update = mysqli_prepare($con, "UPDATE images SET db_likes = ? WHERE id = ?");
mysqli_stmt_bind_param($update, "ii", $count, $postId);
mysqli_stmt_execute($update);

echo json_encode(["liked" => $liked, "count" => (int) $count]);

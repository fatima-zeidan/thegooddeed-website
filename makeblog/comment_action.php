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
require "../inc/avatar_v2.php";

$email = $_SESSION['user'];
$postId = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
$text = trim($_POST['comment_text'] ?? '');

if ($postId <= 0 || $text === '') {
    http_response_code(400);
    echo json_encode(["error" => "Invalid comment"]);
    exit;
}
if (strlen($text) > 500) {
    $text = substr($text, 0, 500);
}

// Look up the commenter's display name + avatar (member, or fall back to admin/email)
$stmt = mysqli_prepare($con, "SELECT db_fullName, db_avatar FROM members WHERE db_email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$member = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$name = $member['db_fullName'] ?? $email;
$avatarFile = $member['db_avatar'] ?? null;

$ins = mysqli_prepare($con, "INSERT INTO comments (post_id, member_email, comment_text) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($ins, "iss", $postId, $email, $text);

if (!mysqli_stmt_execute($ins)) {
    http_response_code(500);
    echo json_encode(["error" => "Could not save comment"]);
    exit;
}
$newCommentId = mysqli_insert_id($con);

$countStmt = mysqli_prepare($con, "SELECT COUNT(*) AS c FROM comments WHERE post_id = ?");
mysqli_stmt_bind_param($countStmt, "i", $postId);
mysqli_stmt_execute($countStmt);
$count = mysqli_fetch_assoc(mysqli_stmt_get_result($countStmt))['c'];

$profileUrl = "../profile.php?email=" . urlencode($email);
$avatarHtml = renderAvatar($avatarFile, $name, "../avatars/", 28);

$html = '<div class="ig-comment" data-comment-id="' . $newCommentId . '">'
      . '<a href="' . htmlspecialchars($profileUrl) . '">' . $avatarHtml . '</a>'
      . '<div class="ig-comment-body">'
      . '<a class="ig-comment-name" href="' . htmlspecialchars($profileUrl) . '">' . htmlspecialchars($name) . '</a> '
      . '<span class="ig-comment-text">' . htmlspecialchars($text) . '</span>'
      . '</div>'
      . '<button class="ig-comment-delete" data-comment-id="' . $newCommentId . '" title="Delete comment" aria-label="Delete comment"><i class="fa-solid fa-xmark"></i></button>'
      . '</div>';

echo json_encode(["success" => true, "html" => $html, "count" => (int) $count]);

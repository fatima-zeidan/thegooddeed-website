<?php
session_start();
require "inc/csrf.php";
csrf_verify_or_die("edit_profile.php");
if(!isset($_SESSION['user']))
{
    header("location:login.php?error=2");
    exit;
}

require "inc/config.php";
$myEmail = $_SESSION['user'];
$bio = $_POST['txtBio'] ?? '';

$avatarFileName = null;
$removeAvatar = isset($_POST['removeAvatar']) && $_POST['removeAvatar'] == '1';

if (isset($_FILES['txtAvatar']) && $_FILES['txtAvatar']['error'] === UPLOAD_ERR_OK) {
    $maxBytes = 8 * 1024 * 1024; // 8MB
    if ($_FILES['txtAvatar']['size'] > $maxBytes) {
        header("location:edit_profile.php?error=filesize");
        exit;
    }

    $tempname = $_FILES['txtAvatar']['tmp_name'];

    // Verify this is actually an image by reading its real content — never
    // trust the browser-supplied Content-Type or the uploaded filename.
    $imageInfo = @getimagesize($tempname);
    $allowedImageTypes = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
        IMAGETYPE_WEBP => 'webp',
    ];

    if (!$imageInfo || !isset($allowedImageTypes[$imageInfo[2]])) {
        header("location:edit_profile.php?error=filetype");
        exit;
    }

    $ext = $allowedImageTypes[$imageInfo[2]]; // extension derived from verified content, never from user input
    $avatarFileName = 'avatar_' . uniqid() . '.' . $ext;
    move_uploaded_file($tempname, "avatars/" . $avatarFileName);
}

// Look up the current avatar filename to delete the old file when replaced or removed
$currentStmt = mysqli_prepare($con, "SELECT db_avatar FROM members WHERE db_email = ?");
mysqli_stmt_bind_param($currentStmt, "s", $myEmail);
mysqli_stmt_execute($currentStmt);
$currentAvatar = mysqli_fetch_assoc(mysqli_stmt_get_result($currentStmt))['db_avatar'] ?? null;

if ($avatarFileName) {
    // A new photo was uploaded: use it (takes priority over the remove checkbox)
    $stmt = mysqli_prepare($con, "UPDATE members SET db_bio = ?, db_avatar = ? WHERE db_email = ?");
    mysqli_stmt_bind_param($stmt, "sss", $bio, $avatarFileName, $myEmail);
    if ($currentAvatar && file_exists("avatars/" . $currentAvatar)) {
        unlink("avatars/" . $currentAvatar);
    }
} elseif ($removeAvatar) {
    $stmt = mysqli_prepare($con, "UPDATE members SET db_bio = ?, db_avatar = NULL WHERE db_email = ?");
    mysqli_stmt_bind_param($stmt, "ss", $bio, $myEmail);
    if ($currentAvatar && file_exists("avatars/" . $currentAvatar)) {
        unlink("avatars/" . $currentAvatar);
    }
} else {
    $stmt = mysqli_prepare($con, "UPDATE members SET db_bio = ? WHERE db_email = ?");
    mysqli_stmt_bind_param($stmt, "ss", $bio, $myEmail);
}
if (mysqli_stmt_execute($stmt)) {
    header("location:profile.php?success=1");
} else {
    header("location:profile.php?error=db");
}
exit;

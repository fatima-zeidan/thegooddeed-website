<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("location:../login.php?error=2");
    exit;
}
require "../inc/csrf.php";
csrf_verify_or_die("blog.php");

require "../inc/config.php";
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$fullName = $_POST["txtName"];
$caption = trim($_POST["txtCaption"] ?? '');
$posterEmail = $_SESSION['user'];

$hasFile = isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE;

// Twitter-style rule: caption and image are each optional, but not both empty
if ($caption === '' && !$hasFile) {
    header("location:blog.php?error=empty");
    exit;
}

$file_name = null;

if ($hasFile) {
    $fileError = $_FILES['image']['error'];

    if ($fileError !== UPLOAD_ERR_OK) {
        header("location:blog.php?error=upload");
        exit;
    }

    $maxBytes = 8 * 1024 * 1024; // 8MB
    if ($_FILES['image']['size'] > $maxBytes) {
        header("location:blog.php?error=filesize");
        exit;
    }

    $tempname = $_FILES['image']['tmp_name'];

    // Validate by reading the file's actual content rather than trusting
    // the browser-supplied type or the uploaded filename.
    $imageInfo = @getimagesize($tempname);
    $allowedImageTypes = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
        IMAGETYPE_WEBP => 'webp',
    ];

    if (!$imageInfo || !isset($allowedImageTypes[$imageInfo[2]])) {
        header("location:blog.php?error=filetype");
        exit;
    }

    $ext = $allowedImageTypes[$imageInfo[2]]; // extension is derived from verified content, never from user input
    $file_name = uniqid('post_', true) . '.' . $ext;

    if (!move_uploaded_file($tempname, "images/" . $file_name)) {
        header("location:blog.php?error=upload");
        exit;
    }
}

$stmt = mysqli_prepare($con, "INSERT INTO images (db_fullName, db_caption, db_file, db_memberEmail) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $fullName, $caption, $file_name, $posterEmail);

if (mysqli_stmt_execute($stmt)) {
    header("location:viewBlog.php?success=1");
    exit;
} else {
    header("location:blog.php?error=upload");
    exit;
}
?>

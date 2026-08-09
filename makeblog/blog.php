<?php
session_start();
require "../inc/csrf.php";
if(!isset($_SESSION['user']))
{
    header("location:../login.php?error=2");
    exit;
}
require "../inc/config.php";
require "../inc/current_member.php";

if (isset($_GET['error'])) {
    if ($_GET['error'] == 'filetype') {
        echo "<script>alert('Please upload an image file (jpg, png, gif, or webp).');</script>";
    } elseif ($_GET['error'] == 'upload') {
        echo "<script>alert('Something went wrong uploading your image. Please try again.');</script>";
    } elseif ($_GET['error'] == 'empty') {
        echo "<script>alert('Please write a caption, add a photo, or both — a post can\\'t be completely empty.');</script>";
    } elseif ($_GET['error'] == 'filesize') {
        echo "<script>alert('That image is too large. Please upload something under 8MB.');</script>";
    }
}
if (isset($_GET['success']) && $_GET['success'] == '1') {
    echo "<script>alert('Your post was shared successfully!');</script>";
}
?>
<html lang="en">
<head>
    <title>Share a Post</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../instagram.css">
</head>
<body class="ds ds-body">

<?php $navPrefix = "../"; require "../inc/site_header.php"; ?>

<div class="ig-wrap">
  <h1 class="ig-page-title" style="font-family:var(--font-display);">Share a New Post</h1>

  <div class="ig-form-card">
    <form id="postForm" action="addImage.php" method="post" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <label for="txtName">Your Name</label>
      <input type="text" id="txtName" name="txtName" value="<?php echo autofill($currentMember, 'db_fullName'); ?>" required>

      <label for="txtCaption">Caption <span style="font-weight:400;color:#999;">(optional)</span></label>
      <textarea id="txtCaption" name="txtCaption" rows="3" placeholder="Say something about this moment..."></textarea>

      <label for="image">Photo <span style="font-weight:400;color:#999;">(optional)</span></label>
      <input type="file" id="image" name="image" accept="image/png, image/jpeg, image/gif, image/webp">

      <button type="submit" class="pill-btn pill-btn-ink" style="width:100%; margin-top:20px;">Post</button>
    </form>
  </div>

  <p style="text-align:center;margin-top:24px;">
    <a href="viewBlog.php" style="color:var(--blue);font-weight:600;">← Back to the feed</a>
  </p>
</div>

<?php $navPrefix = "../"; require "../inc/site_footer.php"; ?>

<script src="../script.js"></script>
<script>
document.getElementById('postForm').addEventListener('submit', function (e) {
  const caption = document.getElementById('txtCaption').value.trim();
  const image = document.getElementById('image').files.length;
  if (!caption && !image) {
    e.preventDefault();
    alert("Please write a caption, add a photo, or both — a post can't be completely empty.");
  }
});
</script>
</body>
</html>

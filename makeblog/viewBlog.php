<?php
session_start();
require "../inc/avatar_v2.php";
require "../inc/comments.php";

require "../inc/config.php";
$loggedIn = isset($_SESSION['user']);

$sql = "SELECT images.*, members.db_fullName AS posterName, members.db_avatar AS posterAvatar
        FROM images
        LEFT JOIN members ON images.db_memberEmail = members.db_email
        ORDER BY images.db_datePosted DESC, images.id DESC";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$myEmail = $_SESSION['user'] ?? null;
$viewerIsAdmin = false;
if ($myEmail) {
    $adminCheckStmt = mysqli_prepare($con, "SELECT db_id FROM admins WHERE db_email = ?");
    mysqli_stmt_bind_param($adminCheckStmt, "s", $myEmail);
    mysqli_stmt_execute($adminCheckStmt);
    $viewerIsAdmin = mysqli_num_rows(mysqli_stmt_get_result($adminCheckStmt)) > 0;
}
$likedPostIds = [];
if ($myEmail) {
    $likedStmt = mysqli_prepare($con, "SELECT post_id FROM likes WHERE member_email = ?");
    mysqli_stmt_bind_param($likedStmt, "s", $myEmail);
    mysqli_stmt_execute($likedStmt);
    $likedResult = mysqli_stmt_get_result($likedStmt);
    while ($row = mysqli_fetch_assoc($likedResult)) {
        $likedPostIds[] = (int) $row['post_id'];
    }
}

if (isset($_GET['success']) && $_GET['success'] == '1') {
    echo "<script>alert('Your post was shared successfully!');</script>";
}
?>
<html lang="en">
<head>
    <title>Blog Feed — The Good Deed Organization</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../instagram.css">
</head>
<body class="ds ds-body">

<?php $navPrefix = "../"; require "../inc/site_header.php"; ?>

<div class="ig-wrap">
  <h1 class="ig-page-title" style="font-family:var(--font-display);">Blog Feed</h1>
  <p style="text-align:center;margin-bottom:24px;">
    <?php if ($loggedIn): ?>
      <a href="blog.php" style="color:var(--blue);font-weight:600;">+ Share a new post</a>
    <?php else: ?>
      <a href="../login.php" style="color:var(--blue);font-weight:600;">Log in to share a post</a>
    <?php endif; ?>
  </p>

  <?php
  $hasPosts = false;
  while ($row = mysqli_fetch_assoc($result)) {
      $hasPosts = true;
      $postId = (int) $row['id'];
      $posterName = $row['posterName'] ?? $row['db_fullName'];
      $isLiked = in_array($postId, $likedPostIds);
      $likeCount = (int) $row['db_likes'];
      $timeAgo = $row['db_datePosted'] ? date("M j, Y g:i A", strtotime($row['db_datePosted'])) : "";
  ?>
  <div class="ig-card">
    <div class="ig-card-header">
      <a href="../profile.php?email=<?php echo urlencode($row['db_memberEmail'] ?? ''); ?>">
        <?php echo renderAvatar($row['posterAvatar'], $posterName, "../avatars/", 40); ?>
      </a>
      <div class="ig-meta">
        <a class="ig-name" href="../profile.php?email=<?php echo urlencode($row['db_memberEmail'] ?? ''); ?>"><?php echo htmlspecialchars($posterName); ?></a>
        <span class="ig-time"><?php echo htmlspecialchars($timeAgo); ?></span>
      </div>
      <?php if ($myEmail && ($row['db_memberEmail'] === $myEmail || $viewerIsAdmin)): ?>
        <button class="ig-delete-btn" data-post-id="<?php echo $postId; ?>" title="Delete post" aria-label="Delete post">
          <i class="fa-solid fa-trash"></i>
        </button>
      <?php endif; ?>
    </div>
    <?php if (!empty($row['db_file'])): ?>
      <img class="ig-card-image" src="images/<?php echo htmlspecialchars($row['db_file']); ?>" alt="Post image">
    <?php endif; ?>
    <div class="ig-card-actions">
      <button class="ig-like-btn <?php echo $isLiked ? 'liked' : ''; ?>" data-post-id="<?php echo $postId; ?>">
        <i class="<?php echo $isLiked ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i>
      </button>
    </div>
    <div class="ig-like-count" id="like-count-<?php echo $postId; ?>">
      <?php echo $likeCount; ?> like<?php echo $likeCount == 1 ? '' : 's'; ?>
    </div>
    <?php if (!empty($row['db_caption'])): ?>
    <div class="ig-caption">
      <span class="ig-caption-name"><?php echo htmlspecialchars($posterName); ?></span>
      <?php echo htmlspecialchars($row['db_caption']); ?>
    </div>
    <?php endif; ?>
    <?php echo renderComments($con, $postId, "../avatars/", "../profile.php"); ?>
  </div>
  <?php } ?>

  <?php if (!$hasPosts): ?>
    <p class="profile-empty">No posts yet. Be the first to <a href="blog.php">share something</a>!</p>
  <?php endif; ?>
</div>

<?php $navPrefix = "../"; require "../inc/site_footer.php"; ?>

<script src="../scroll-reveal.js"></script>
<script src="../script.js"></script>
<script>
const isLoggedIn = <?php echo $loggedIn ? 'true' : 'false'; ?>;
const csrfToken = "<?php require_once "../inc/csrf.php"; echo htmlspecialchars(csrf_token()); ?>";

document.querySelectorAll('.ig-like-btn').forEach(function (btn) {
  btn.addEventListener('click', function () {
    if (!isLoggedIn) {
      window.location.href = '../login.php';
      return;
    }
    const postId = btn.dataset.postId;
    fetch('like_action.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'post_id=' + encodeURIComponent(postId) + '&csrf_token=' + encodeURIComponent(csrfToken)
    })
    .then(r => r.json())
    .then(data => {
      if (data.error) return;
      const icon = btn.querySelector('i');
      if (data.liked) {
        btn.classList.add('liked');
        icon.classList.remove('fa-regular');
        icon.classList.add('fa-solid');
      } else {
        btn.classList.remove('liked');
        icon.classList.remove('fa-solid');
        icon.classList.add('fa-regular');
      }
      const countEl = document.getElementById('like-count-' + postId);
      countEl.textContent = data.count + (data.count == 1 ? ' like' : ' likes');
    });
  });
});

document.querySelectorAll('.ig-comment-form').forEach(function (form) {
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!isLoggedIn) {
      window.location.href = '../login.php';
      return;
    }
    const postId = form.dataset.postId;
    const input = form.querySelector('.ig-comment-input');
    const text = input.value.trim();
    if (!text) return;

    const submitBtn = form.querySelector('.ig-comment-submit');
    submitBtn.disabled = true;

    fetch('comment_action.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'post_id=' + encodeURIComponent(postId) + '&comment_text=' + encodeURIComponent(text) + '&csrf_token=' + encodeURIComponent(csrfToken)
    })
    .then(r => r.json())
    .then(data => {
      submitBtn.disabled = false;
      if (data.error) {
        alert('Could not post your comment. Please try again.');
        return;
      }
      document.getElementById('comments-' + postId).insertAdjacentHTML('beforeend', data.html);
      document.getElementById('comment-count-' + postId).textContent = data.count + (data.count == 1 ? ' comment' : ' comments');
      input.value = '';
    })
    .catch(() => { submitBtn.disabled = false; });
  });
});

document.querySelectorAll('.ig-delete-btn').forEach(function (btn) {
  btn.addEventListener('click', function () {
    if (!confirm('Delete this post? This cannot be undone.')) return;
    const postId = btn.dataset.postId;
    btn.disabled = true;

    fetch('delete_post_action.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'post_id=' + encodeURIComponent(postId) + '&csrf_token=' + encodeURIComponent(csrfToken)
    })
    .then(r => r.json())
    .then(data => {
      if (data.error) {
        alert('Could not delete this post. Please try again.');
        btn.disabled = false;
        return;
      }
      btn.closest('.ig-card').remove();
    })
    .catch(() => { btn.disabled = false; });
  });
});

// Event delegation, since comments can be added to the page dynamically
document.addEventListener('click', function (e) {
  const delBtn = e.target.closest('.ig-comment-delete');
  if (!delBtn) return;
  if (!confirm('Delete this comment?')) return;

  const commentId = delBtn.dataset.commentId;
  const commentEl = delBtn.closest('.ig-comment');
  const commentsContainer = delBtn.closest('.ig-comments');
  delBtn.disabled = true;

  fetch('delete_comment_action.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'comment_id=' + encodeURIComponent(commentId) + '&csrf_token=' + encodeURIComponent(csrfToken)
  })
  .then(r => r.json())
  .then(data => {
    if (data.error) {
      alert('Could not delete this comment. Please try again.');
      delBtn.disabled = false;
      return;
    }
    const postId = commentsContainer.id.replace('comments-', '');
    commentEl.remove();
    const countEl = document.getElementById('comment-count-' + postId);
    if (countEl) countEl.textContent = data.count + (data.count == 1 ? ' comment' : ' comments');
  })
  .catch(() => { delBtn.disabled = false; });
});
</script>
</body>
</html>

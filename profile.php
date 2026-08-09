<?php
session_start();
if(!isset($_SESSION['user']))
{
    header("location:login.php?error=2");
    exit;
}
require "inc/avatar_v2.php";
require "inc/comments.php";

if (isset($_GET['success']) && $_GET['success'] == '1') {
    echo "<script>alert('Profile updated successfully!');</script>";
}
if (isset($_GET['error']) && $_GET['error'] == 'db') {
    echo "<script>alert('Something went wrong updating your profile. Please try again.');</script>";
}

require "inc/config.php";
$myEmail = $_SESSION['user'];

// Which profile to display — defaults to the logged-in user's own
$viewingEmail = isset($_GET['email']) && $_GET['email'] !== '' ? $_GET['email'] : $myEmail;
$isOwnProfile = ($viewingEmail === $myEmail);

$stmt = mysqli_prepare($con, "SELECT * FROM members WHERE db_email = ?");
mysqli_stmt_bind_param($stmt, "s", $viewingEmail);
mysqli_stmt_execute($stmt);
$member = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Fallback for admins (who aren't in the members table) so the page still works
$isAdmin = false;
if (!$member) {
    $adminStmt = mysqli_prepare($con, "SELECT db_email FROM admins WHERE db_email = ?");
    mysqli_stmt_bind_param($adminStmt, "s", $viewingEmail);
    mysqli_stmt_execute($adminStmt);
    $adminRow = mysqli_fetch_assoc(mysqli_stmt_get_result($adminStmt));
    if ($adminRow) {
        $isAdmin = true;
        $member = ["db_fullName" => "Admin", "db_email" => $viewingEmail, "db_gender" => "", "db_birthdate" => null, "db_avatar" => null, "db_bio" => "Organization administrator."];
    }
}

$postsStmt = mysqli_prepare($con, "SELECT * FROM images WHERE db_memberEmail = ? ORDER BY db_datePosted DESC, id DESC");
mysqli_stmt_bind_param($postsStmt, "s", $viewingEmail);
mysqli_stmt_execute($postsStmt);
$postsResult = mysqli_stmt_get_result($postsStmt);
$postCount = mysqli_num_rows($postsResult);

$viewerIsAdmin = false;
if (!$isOwnProfile) {
    $viewerAdminStmt = mysqli_prepare($con, "SELECT db_id FROM admins WHERE db_email = ?");
    mysqli_stmt_bind_param($viewerAdminStmt, "s", $myEmail);
    mysqli_stmt_execute($viewerAdminStmt);
    $viewerIsAdmin = mysqli_num_rows(mysqli_stmt_get_result($viewerAdminStmt)) > 0;
}

// Which of these posts has the CURRENT logged-in user (not the profile owner) liked?
$likedPostIds = [];
$likedStmt = mysqli_prepare($con, "SELECT post_id FROM likes WHERE member_email = ?");
mysqli_stmt_bind_param($likedStmt, "s", $myEmail);
mysqli_stmt_execute($likedStmt);
$likedResult = mysqli_stmt_get_result($likedStmt);
while ($row = mysqli_fetch_assoc($likedResult)) {
    $likedPostIds[] = (int) $row['post_id'];
}
?>
<html lang="en">
<head>
    <title><?php echo $isOwnProfile ? "My Profile" : htmlspecialchars($member['db_fullName'] ?? 'Profile'); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="instagram.css">
</head>
<body class="ds ds-body">

<?php $navPrefix = ""; require "inc/site_header.php"; ?>

<div class="ig-wrap">

  <?php if (!$member): ?>
    <p class="profile-empty">We couldn't find that profile.</p>
  <?php else: ?>

  <div class="profile-card">
    <div class="profile-banner"></div>
    <div class="profile-header">
      <?php echo renderAvatar($member['db_avatar'], $member['db_fullName'], "avatars/", 96); ?>
      <div class="profile-info">
        <h2><?php echo htmlspecialchars($member['db_fullName']); ?></h2>
        <div class="profile-email"><?php echo htmlspecialchars($member['db_email']); ?></div>
      </div>
    </div>

    <div class="profile-stats">
      <div><strong><?php echo $postCount; ?></strong><span>Posts</span></div>
      <?php if (!empty($member['db_gender'])): ?>
      <div><strong><?php echo htmlspecialchars(ucfirst($member['db_gender'])); ?></strong><span>Gender</span></div>
      <?php endif; ?>
      <?php if (!empty($member['db_birthdate'])): ?>
      <div><strong><?php echo htmlspecialchars(date("M j, Y", strtotime($member['db_birthdate']))); ?></strong><span>Birthdate</span></div>
      <?php endif; ?>
    </div>

    <div class="profile-bio">
      <?php echo $member['db_bio'] ? nl2br(htmlspecialchars($member['db_bio'])) : '<em style="color:#999;">No bio yet.</em>'; ?>
    </div>

    <?php if ($isOwnProfile && !$isAdmin): ?>
    <div class="profile-actions">
      <a href="edit_profile.php" class="btn">Edit Profile</a>
    </div>
    <?php endif; ?>
  </div>

  <div class="profile-grid-title"><?php echo $isOwnProfile ? "My Posts" : htmlspecialchars($member['db_fullName']) . "'s Posts"; ?></div>

  <?php if ($postCount > 0): ?>
    <?php while ($post = mysqli_fetch_assoc($postsResult)):
      $postId = (int) $post['id'];
      $isLiked = in_array($postId, $likedPostIds);
      $likeCount = (int) $post['db_likes'];
      $timeAgo = $post['db_datePosted'] ? date("M j, Y g:i A", strtotime($post['db_datePosted'])) : "";
    ?>
    <div class="ig-card">
      <div class="ig-card-header">
        <?php echo renderAvatar($member['db_avatar'], $member['db_fullName'], "avatars/", 40); ?>
        <div class="ig-meta">
          <span class="ig-name"><?php echo htmlspecialchars($member['db_fullName']); ?></span>
          <span class="ig-time"><?php echo htmlspecialchars($timeAgo); ?></span>
        </div>
        <?php if ($isOwnProfile || $viewerIsAdmin): ?>
          <button class="ig-delete-btn" data-post-id="<?php echo $postId; ?>" title="Delete post" aria-label="Delete post">
            <i class="fa-solid fa-trash"></i>
          </button>
        <?php endif; ?>
      </div>
      <?php if (!empty($post['db_file'])): ?>
        <img class="ig-card-image" src="makeblog/images/<?php echo htmlspecialchars($post['db_file']); ?>" alt="Post image">
      <?php endif; ?>
      <div class="ig-card-actions">
        <button class="ig-like-btn <?php echo $isLiked ? 'liked' : ''; ?>" data-post-id="<?php echo $postId; ?>">
          <i class="<?php echo $isLiked ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i>
        </button>
      </div>
      <div class="ig-like-count" id="like-count-<?php echo $postId; ?>">
        <?php echo $likeCount; ?> like<?php echo $likeCount == 1 ? '' : 's'; ?>
      </div>
      <?php if (!empty($post['db_caption'])): ?>
      <div class="ig-caption">
        <span class="ig-caption-name"><?php echo htmlspecialchars($member['db_fullName']); ?></span>
        <?php echo htmlspecialchars($post['db_caption']); ?>
      </div>
      <?php endif; ?>
      <?php echo renderComments($con, $postId, "avatars/", "profile.php"); ?>
    </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="profile-empty">
      <?php echo $isOwnProfile
          ? 'You haven\'t shared any posts yet. <a href="makeblog/blog.php">Share your first one!</a>'
          : htmlspecialchars($member['db_fullName']) . " hasn't shared any posts yet."; ?>
    </p>
  <?php endif; ?>

  <?php endif; ?>
</div>

<?php $navPrefix = ""; require "inc/site_footer.php"; ?>

<script src="scroll-reveal.js"></script>
<script src="script.js"></script>
<script>
const csrfToken = "<?php require_once "inc/csrf.php"; echo htmlspecialchars(csrf_token()); ?>";
document.querySelectorAll('.ig-like-btn').forEach(function (btn) {
  btn.addEventListener('click', function () {
    const postId = btn.dataset.postId;
    fetch('makeblog/like_action.php', {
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
    const postId = form.dataset.postId;
    const input = form.querySelector('.ig-comment-input');
    const text = input.value.trim();
    if (!text) return;

    const submitBtn = form.querySelector('.ig-comment-submit');
    submitBtn.disabled = true;

    fetch('makeblog/comment_action.php', {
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

    fetch('makeblog/delete_post_action.php', {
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

  fetch('makeblog/delete_comment_action.php', {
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

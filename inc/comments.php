<?php
// Renders the comments list + "add a comment" form for one post.
// $avatarPrefix / $profilePrefix let this work from both root-level pages
// (profile.php) and pages one directory down (makeblog/*.php).
function renderComments($con, $postId, $avatarPrefix = "avatars/", $profilePrefix = "profile.php") {
    require_once __DIR__ . "/avatar_v2.php";

    $viewerEmail = $_SESSION['user'] ?? null;
    $viewerIsAdmin = false;
    if ($viewerEmail) {
        $adminStmt = mysqli_prepare($con, "SELECT db_id FROM admins WHERE db_email = ?");
        mysqli_stmt_bind_param($adminStmt, "s", $viewerEmail);
        mysqli_stmt_execute($adminStmt);
        $viewerIsAdmin = mysqli_num_rows(mysqli_stmt_get_result($adminStmt)) > 0;
    }

    $stmt = mysqli_prepare($con, "SELECT c.*, m.db_fullName, m.db_avatar FROM comments c
                                   LEFT JOIN members m ON c.member_email = m.db_email
                                   WHERE c.post_id = ? ORDER BY c.created_at ASC, c.id ASC");
    mysqli_stmt_bind_param($stmt, "i", $postId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $comments = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $comments[] = $row;
    }
    $count = count($comments);

    ob_start();
    ?>
    <div class="ig-comment-count" id="comment-count-<?php echo $postId; ?>">
        <?php echo $count; ?> comment<?php echo $count == 1 ? '' : 's'; ?>
    </div>
    <div class="ig-comments" id="comments-<?php echo $postId; ?>">
        <?php foreach ($comments as $c):
            $name = $c['db_fullName'] ?? $c['member_email'];
            $profileUrl = $profilePrefix . "?email=" . urlencode($c['member_email']);
            $canDelete = $viewerEmail && ($c['member_email'] === $viewerEmail || $viewerIsAdmin);
        ?>
        <div class="ig-comment" data-comment-id="<?php echo (int) $c['id']; ?>">
            <a href="<?php echo htmlspecialchars($profileUrl); ?>">
                <?php echo renderAvatar($c['db_avatar'], $name, $avatarPrefix, 28); ?>
            </a>
            <div class="ig-comment-body">
                <a class="ig-comment-name" href="<?php echo htmlspecialchars($profileUrl); ?>"><?php echo htmlspecialchars($name); ?></a>
                <span class="ig-comment-text"><?php echo htmlspecialchars($c['comment_text']); ?></span>
            </div>
            <?php if ($canDelete): ?>
                <button class="ig-comment-delete" data-comment-id="<?php echo (int) $c['id']; ?>" title="Delete comment" aria-label="Delete comment">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <form class="ig-comment-form" data-post-id="<?php echo $postId; ?>">
        <input type="text" class="ig-comment-input" placeholder="Add a comment..." maxlength="500" required>
        <button type="submit" class="ig-comment-submit">Post</button>
    </form>
    <?php
    return ob_get_clean();
}

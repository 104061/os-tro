<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

/** @var PDO $pdo */
$currentUser = current_user($pdo);
$pageTitle = 'Posts';

$stmt = $pdo->query(
    'SELECT forum_posts.*, users.username, profiles.display_name,
            (SELECT COUNT(*) FROM forum_post_media WHERE post_id = forum_posts.id) AS media_count
     FROM forum_posts
     INNER JOIN users ON users.id = forum_posts.user_id
     LEFT JOIN profiles ON profiles.user_id = users.id
     ORDER BY forum_posts.created_at DESC
     LIMIT 50'
);
$posts = $stmt->fetchAll();

include __DIR__ . '/_layout_top.php';
?>

<div class="card">
    <h2>Recent posts</h2>
    <?php if (!$posts): ?>
        <p>No posts yet.</p>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <div class="card">
                <h3><?php echo h($post['title']); ?></h3>
                <p>by <?php echo h($post['display_name'] ?: $post['username']); ?> • <?php echo h($post['created_at']); ?></p>
                <p><?php echo h(mb_strimwidth($post['body'], 0, 160, '...')); ?></p>
                <p>Media: <?php echo (int) $post['media_count']; ?></p>
                <a class="button secondary" href="post_view.php?id=<?php echo (int) $post['id']; ?>">View</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/_layout_bottom.php'; ?>

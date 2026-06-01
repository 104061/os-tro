<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

/** @var PDO $pdo */
$currentUser = current_user($pdo);
$pageTitle = 'Post';

$postId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($postId <= 0) {
    redirect('posts.php');
}

$stmt = $pdo->prepare(
    'SELECT forum_posts.*, users.username, profiles.display_name
     FROM forum_posts
     INNER JOIN users ON users.id = forum_posts.user_id
     LEFT JOIN profiles ON profiles.user_id = users.id
     WHERE forum_posts.id = :id'
);
$stmt->execute([':id' => $postId]);
$post = $stmt->fetch();

if (!$post) {
    redirect('posts.php');
}

$stmt = $pdo->prepare('SELECT * FROM forum_post_media WHERE post_id = :post_id');
$stmt->execute([':post_id' => $postId]);
$media = $stmt->fetchAll();

include __DIR__ . '/_layout_top.php';
?>

<div class="card">
    <h2><?php echo h($post['title']); ?></h2>
    <p>by <?php echo h($post['display_name'] ?: $post['username']); ?> • <?php echo h($post['created_at']); ?></p>
    <p><?php echo nl2br(h($post['body'])); ?></p>

    <?php if ($media): ?>
        <div class="media-grid">
            <?php foreach ($media as $item): ?>
                <img src="<?php echo h(asset_url($item['media_path'])); ?>" alt="Post media">
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/_layout_bottom.php'; ?>

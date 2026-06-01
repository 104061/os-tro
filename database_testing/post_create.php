<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

/** @var PDO $pdo */
$currentUser = require_login($pdo);

$pageTitle = 'New Post';
$errors = [];
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $isPublished = isset($_POST['is_published']) ? 1 : 0;

    if ($title === '') {
        $errors[] = 'Title is required.';
    }

    if ($body === '') {
        $errors[] = 'Body is required.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO forum_posts (user_id, title, body, is_published) VALUES (:user_id, :title, :body, :is_published)'
            );
            $stmt->execute([
                ':user_id' => $currentUser['id'],
                ':title' => $title,
                ':body' => $body,
                ':is_published' => $isPublished,
            ]);

            $postId = (int) $pdo->lastInsertId();

            if (!empty($_FILES['media_files'])) {
                $files = normalize_files_array($_FILES['media_files']);
                foreach ($files as $file) {
                    $mediaInfo = save_uploaded_image($file, 'posts', (int) $currentUser['id']);
                    if (!$mediaInfo) {
                        continue;
                    }

                    $stmt = $pdo->prepare(
                        'INSERT INTO forum_post_media (post_id, media_path, media_type, mime_type, size_bytes, width, height)
                         VALUES (:post_id, :media_path, :media_type, :mime_type, :size_bytes, :width, :height)'
                    );
                    $stmt->execute([
                        ':post_id' => $postId,
                        ':media_path' => $mediaInfo['path'],
                        ':media_type' => 'image',
                        ':mime_type' => $mediaInfo['mime'],
                        ':size_bytes' => $mediaInfo['size'],
                        ':width' => $mediaInfo['width'],
                        ':height' => $mediaInfo['height'],
                    ]);
                }
            }

            $notice = 'Post created.';
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }
}

include __DIR__ . '/_layout_top.php';
?>

<div class="card">
    <h2>Create post</h2>
    <?php if ($notice): ?>
        <div class="notice"><?php echo h($notice); ?></div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="error-list">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo h($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="form-row">
            <label for="title">Title</label>
            <input id="title" name="title" type="text" required>
        </div>
        <div class="form-row">
            <label for="body">Body</label>
            <textarea id="body" name="body" rows="5" required></textarea>
        </div>
        <div class="form-row">
            <label for="media_files">Images (optional)</label>
            <input id="media_files" name="media_files[]" type="file" accept="image/*" multiple>
        </div>
        <div class="form-row">
            <label>
                <input name="is_published" type="checkbox" checked>
                Publish now
            </label>
        </div>
        <button class="button" type="submit">Create post</button>
    </form>
</div>

<?php include __DIR__ . '/_layout_bottom.php'; ?>

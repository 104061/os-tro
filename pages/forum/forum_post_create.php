<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';
require_once __DIR__ . '/../../lib/ForumMediaPaths.php';
require_once __DIR__ . '/../../lib/ForumTheme.php';
require_once __DIR__ . '/../../lib/ForumCsrf.php';
require_once __DIR__ . '/../../lib/ForumRateLimit.php';

$pdo = DB::getConnection();
ForumAuth::startSession();
$currentUser = ForumAuth::requireLogin($pdo, 'forum_account_creation.php');
$headerAvatarUrl = ForumMediaPaths::forumHeaderAvatarUrl($currentUser);
$profileUrl = 'forum_profile.php';
$csrfToken = ForumCsrf::token('post_create');
$errors = [];
$notice = '';
$title = '';
$bodyHtml = '';
$selectedUserId = (int) $currentUser['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!ForumCsrf::validate('post_create', (string) ($_POST['csrf_token'] ?? ''))) {
        $errors[] = 'Your session expired. Please refresh and try again.';
    } elseif (!ForumRateLimit::check('post_create', 5, 300)) {
        $errors[] = 'You are creating posts too quickly. Please wait a few minutes.';
    }

    $title = trim((string) ($_POST['title'] ?? ''));
    $bodyHtml = trim((string) ($_POST['body_html'] ?? ''));

    if ($title === '') {
        $errors[] = 'Title is required.';
    } elseif (mb_strlen($title) > 160) {
        $errors[] = 'Title is too long (max 160 characters).';
    }

    if (trim(preg_replace('/\s+/u', ' ', strip_tags($bodyHtml))) === '') {
        $errors[] = 'Body is required.';
    } elseif (strlen($bodyHtml) > 200000) {
        // 200KB cap on body to stop someone pasting a huge base64 image string.
        $errors[] = 'Post body is too large (max 200KB).';
    }

    if (!$errors) {
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO forum_posts (user_id, title, body, is_published)
                 VALUES (:user_id, :title, :body, :is_published)'
            );
            $stmt->execute([
                ':user_id' => $selectedUserId,
                ':title' => $title,
                ':body' => $bodyHtml,
                ':is_published' => 1,
            ]);

            $postId = (int) $pdo->lastInsertId();
            insertPostMediaRows($pdo, $postId, extractUploadedImagePaths($bodyHtml));

            $pdo->commit();
            header('Location: forum_detail.php?id=' . $postId);
            exit;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $errors[] = 'Failed to create post. Please try again.';
        }
    }
}

$currentTheme = ForumTheme::current();

include __DIR__ . '/forum_post_create_view.php';

function extractUploadedImagePaths(string $bodyHtml): array
{
    $matches = [];
    preg_match_all('/<img[^>]+src=["\']([^"\']+)["\']/i', $bodyHtml, $matches);
    $srcValues = isset($matches[1]) && is_array($matches[1]) ? $matches[1] : [];

    $paths = [];
    foreach ($srcValues as $src) {
        $storedPath = ForumMediaPaths::normalizeStoredPathFromHtml((string) $src);
        if ($storedPath !== null && strpos($storedPath, ForumMediaPaths::storedPath(ForumMediaPaths::TYPE_POST, '')) === 0) {
            $paths[$storedPath] = true;
        }
    }

    return array_keys($paths);
}

function insertPostMediaRows(PDO $pdo, int $postId, array $storedPaths): void
{
    if (!$storedPaths) {
        return;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO forum_post_media (post_id, media_path, media_type, mime_type, size_bytes, width, height)
         VALUES (:post_id, :media_path, :media_type, :mime_type, NULL, NULL, NULL)'
    );

    foreach ($storedPaths as $storedPath) {
        $stmt->execute([
            ':post_id' => $postId,
            ':media_path' => $storedPath,
            ':media_type' => 'image',
            ':mime_type' => guessImageMimeType($storedPath),
        ]);
    }
}

function guessImageMimeType(string $storedPath): ?string
{
    $extension = strtolower((string) pathinfo($storedPath, PATHINFO_EXTENSION));

    $map = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
    ];

    return $map[$extension] ?? null;
}


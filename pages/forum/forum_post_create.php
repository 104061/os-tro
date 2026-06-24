<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';
require_once __DIR__ . '/../../lib/ForumMediaPaths.php';

$pdo = DB::getConnection();
ForumAuth::startSession();
$currentUser = ForumAuth::requireLogin($pdo, 'forum_account_creation.php');
$headerAvatarUrl = ForumMediaPaths::forumHeaderAvatarUrl($currentUser);
$errors = [];
$notice = '';
$title = '';
$bodyHtml = '';
$selectedUserId = (int) $currentUser['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim((string) ($_POST['title'] ?? ''));
    $bodyHtml = trim((string) ($_POST['body_html'] ?? ''));

    if ($title === '') {
        $errors[] = 'Title is required.';
    }

    if (trim(preg_replace('/\s+/u', ' ', strip_tags($bodyHtml))) === '') {
        $errors[] = 'Body is required.';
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
            header('Location: forum_homepage.php?created=1');
            exit;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $errors[] = 'Failed to create post. Please try again.';
        }
    }
}

$currentTheme = isset($_COOKIE['forum_theme']) && in_array($_COOKIE['forum_theme'], ['aero','aqua','eco','miku','teto','neru','ussr'], true)
    ? (string) $_COOKIE['forum_theme'] : 'aero';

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



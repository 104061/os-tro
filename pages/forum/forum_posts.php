<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';
require_once __DIR__ . '/../../lib/ForumMediaPaths.php';

$pdo = DB::getConnection();
ForumAuth::startSession();
$currentUser = ForumAuth::currentUser($pdo);
$profileUrl = $currentUser !== null ? 'forum_profile.php' : 'forum_account_creation.php';
$headerAvatarUrl = ForumMediaPaths::forumHeaderAvatarUrl($currentUser);
$notice = isset($_GET['created']) ? 'Your post was created successfully.' : '';
$posts = getForumPosts($pdo);

function getForumPosts(PDO $pdo): array
{
    $stmt = $pdo->query("
        SELECT fp.*, COALESCE(u.username, 'unknown') AS username, p.avatar_path
        FROM forum_posts fp
        LEFT JOIN users u ON fp.user_id = u.id
        LEFT JOIN profiles p ON p.user_id = u.id
        ORDER BY fp.created_at DESC
    ");

    $rows = $stmt->fetchAll();
    foreach ($rows as &$row) {
        $row['author_avatar_url'] = ForumMediaPaths::forumAvatarUrlFromPath((string) ($row['avatar_path'] ?? ''));
    }
    unset($row);

    return $rows;
}

$currentTheme = isset($_COOKIE['forum_theme']) && in_array($_COOKIE['forum_theme'], ['aero','aqua','eco','miku','teto','neru','ussr'], true)
    ? (string) $_COOKIE['forum_theme'] : 'aero';

include __DIR__ . '/forum_posts_view.php';


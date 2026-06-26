<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';
require_once __DIR__ . '/../../lib/ForumMediaPaths.php';
require_once __DIR__ . '/../../lib/ForumTheme.php';
require_once __DIR__ . '/../../lib/ForumRateLimit.php';

$pdo = DB::getConnection();
ForumAuth::startSession();
$currentUser = ForumAuth::currentUser($pdo);

$profileUrl = $currentUser !== null ? 'forum_profile.php' : 'forum_account_creation.php';
$headerAvatarUrl = ForumMediaPaths::forumHeaderAvatarUrl($currentUser);

// Hard cap to prevent abuse / huge LIKE scans.
$rawQuery = (string) ($_GET['q'] ?? '');
if (mb_strlen($rawQuery) > 100) {
    $rawQuery = mb_substr($rawQuery, 0, 100);
}
$query = trim($rawQuery);
$notice = '';

$posts = [];
$people = [];

if ($query !== '') {
    if (!ForumRateLimit::check('search', 30, 60)) {
        $notice = 'You are searching too quickly. Please wait a moment.';
    } else {
        $posts = searchForumPosts($pdo, $query);
        $people = searchForumPeople($pdo, $query);
    }
}

function searchForumPosts(PDO $pdo, string $query): array
{
    $like = '%' . $query . '%';

    $stmt = $pdo->prepare("
        SELECT
            fp.*,
            COALESCE(u.username, 'unknown') AS username,
            p.avatar_path
        FROM forum_posts fp
        LEFT JOIN users u ON fp.user_id = u.id
        LEFT JOIN profiles p ON p.user_id = u.id
        WHERE
            fp.title LIKE :like
            OR fp.body LIKE :like
            OR u.username LIKE :like
        ORDER BY fp.created_at DESC
        LIMIT 60
    ");
    $stmt->execute(['like' => $like]);

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as &$row) {
        $row['author_avatar_url'] = ForumMediaPaths::forumAvatarUrlFromPath((string) ($row['avatar_path'] ?? ''));
    }
    unset($row);

    return $rows;
}

function searchForumPeople(PDO $pdo, string $query): array
{
    $like = '%' . $query . '%';

    $stmt = $pdo->prepare("
        SELECT
            u.id,
            u.username,
            p.avatar_path
        FROM users u
        LEFT JOIN profiles p ON p.user_id = u.id
        WHERE u.username LIKE :like
        ORDER BY u.username ASC
        LIMIT 30
    ");
    $stmt->execute(['like' => $like]);

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as &$row) {
        $row['avatar_url'] = ForumMediaPaths::forumAvatarUrlFromPath((string) ($row['avatar_path'] ?? ''));
    }
    unset($row);

    return $rows;
}

$currentTheme = ForumTheme::current();

include __DIR__ . '/forum_search_view.php';

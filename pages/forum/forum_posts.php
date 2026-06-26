<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';
require_once __DIR__ . '/../../lib/ForumMediaPaths.php';
require_once __DIR__ . '/../../lib/ForumTheme.php';
require_once __DIR__ . '/../../lib/ForumDateTime.php';

$pdo = DB::getConnection();
ForumAuth::startSession();
$currentUser = ForumAuth::currentUser($pdo);
$profileUrl = $currentUser !== null ? 'forum_profile.php' : 'forum_account_creation.php';
$headerAvatarUrl = ForumMediaPaths::forumHeaderAvatarUrl($currentUser);

$notice = '';
if (isset($_GET['created'])) {
    $notice = 'Your post was created successfully.';
} elseif (isset($_GET['deleted'])) {
    $notice = 'Post deleted.';
}

$sort = (string) ($_GET['sort'] ?? 'latest');
if (!in_array($sort, ['latest', 'popular', 'oldest'], true)) {
    $sort = 'latest';
}

$onlyMine = $currentUser !== null && (string) ($_GET['mine'] ?? '') === '1';
$ownUserId = $currentUser !== null ? (int) $currentUser['id'] : 0;

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 12;

$posts = getForumPosts($pdo, $sort, $onlyMine, $ownUserId, $page, $perPage);
$totalPosts = countForumPosts($pdo, $onlyMine, $ownUserId);
$totalPages = max(1, (int) ceil($totalPosts / $perPage));

function getForumPosts(PDO $pdo, string $sort, bool $onlyMine, int $userId, int $page, int $perPage): array
{
    $orderClause = match ($sort) {
        'popular' => 'comment_count DESC, fp.created_at DESC, fp.id DESC',
        'oldest'  => 'fp.created_at ASC, fp.id ASC',
        default   => 'fp.created_at DESC, fp.id DESC',
    };

    $whereClause = '';
    $params = [];
    if ($onlyMine && $userId > 0) {
        $whereClause = 'WHERE fp.user_id = :user_id';
        $params[':user_id'] = $userId;
    }

    $offset = ($page - 1) * $perPage;

    $sql = "SELECT
                fp.id,
                fp.user_id,
                fp.title,
                fp.body,
                fp.created_at,
                COALESCE(u.username, 'unknown') AS username,
                p.avatar_path,
                COALESCE(cc.comment_count, 0) AS comment_count,
                COALESCE(mc.media_count, 0)   AS media_count
            FROM forum_posts fp
            LEFT JOIN users u ON fp.user_id = u.id
            LEFT JOIN profiles p ON p.user_id = u.id
            LEFT JOIN (
                SELECT post_id, COUNT(*) AS comment_count
                FROM forum_comments
                GROUP BY post_id
            ) cc ON cc.post_id = fp.id
            LEFT JOIN (
                SELECT post_id, COUNT(*) AS media_count
                FROM forum_post_media
                GROUP BY post_id
            ) mc ON mc.post_id = fp.id
            {$whereClause}
            ORDER BY {$orderClause}
            LIMIT :limit OFFSET :offset";

    $stmt = $pdo->prepare($sql);
    foreach ($params as $name => $value) {
        $stmt->bindValue($name, $value, PDO::PARAM_INT);
    }
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $rows = $stmt->fetchAll();
    foreach ($rows as &$row) {
        $row['author_avatar_url'] = ForumMediaPaths::forumAvatarUrlFromPath((string) ($row['avatar_path'] ?? ''));
    }
    unset($row);

    return $rows;
}

function countForumPosts(PDO $pdo, bool $onlyMine, int $userId): int
{
    if ($onlyMine && $userId > 0) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM forum_posts WHERE user_id = :user_id');
        $stmt->execute([':user_id' => $userId]);
    } else {
        $stmt = $pdo->query('SELECT COUNT(*) FROM forum_posts');
    }
    return (int) $stmt->fetchColumn();
}

$currentTheme = ForumTheme::current();

include __DIR__ . '/forum_posts_view.php';


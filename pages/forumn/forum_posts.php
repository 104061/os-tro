<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';

$pdo = DB::getConnection();
$notice = isset($_GET['created']) ? 'Your post was created successfully.' : '';
$posts = getForumPosts($pdo);

function getForumPosts(PDO $pdo): array
{
    $stmt = $pdo->query("
        SELECT fp.*, COALESCE(u.username, 'unknown') AS username
        FROM forum_posts fp
        LEFT JOIN users u ON fp.user_id = u.id
        ORDER BY fp.created_at DESC
    ");

    return $stmt->fetchAll();
}

include __DIR__ . '/forum_posts_view.php';


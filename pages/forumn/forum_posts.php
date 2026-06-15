<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';

$pdo = DB::getConnection();
ForumAuth::startSession();
$currentUser = ForumAuth::currentUser($pdo);
$profileUrl = $currentUser !== null ? 'forum_profile.php' : 'forum_account_creation.php';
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


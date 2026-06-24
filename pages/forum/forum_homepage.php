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
$announcements = getForumAnnouncements($pdo);

function getForumAnnouncements(PDO $pdo): array
{
    $stmt = $pdo->query("
        SELECT fa.*, COALESCE(u.username, 'unknown') AS username
        FROM forum_announcements fa
        LEFT JOIN users u ON fa.user_id = u.id
        ORDER BY fa.created_at DESC
    ");

    return $stmt->fetchAll();
}

$currentTheme = isset($_COOKIE['forum_theme']) && in_array($_COOKIE['forum_theme'], ['aero','aqua','eco','miku','teto','neru','ussr'], true)
    ? (string) $_COOKIE['forum_theme'] : 'aero';

include __DIR__ . '/forum_homepage_view.php';

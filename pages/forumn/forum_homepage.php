<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';

$pdo = DB::getConnection();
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

include __DIR__ . '/forum_homepage_view.php';

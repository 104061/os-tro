<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';

$pdo = DB::getConnection();
$errors = [];
$notice = '';
$title = '';
$bodyHtml = '';
$isPublished = 1;
$users = getForumUsers($pdo);
$selectedUserId = (int) ($users[0]['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim((string) ($_POST['title'] ?? ''));
    $bodyHtml = trim((string) ($_POST['body_html'] ?? ''));
    $selectedUserId = (int) ($_POST['user_id'] ?? $selectedUserId);
    $isPublished = isset($_POST['is_published']) ? 1 : 0;

    if ($title === '') {
        $errors[] = 'Title is required.';
    }

    if (trim(preg_replace('/\s+/u', ' ', strip_tags($bodyHtml))) === '') {
        $errors[] = 'Body is required.';
    }

    if ($selectedUserId <= 0) {
        $errors[] = 'Please choose a valid author.';
    } elseif (findForumUser($pdo, $selectedUserId) === null) {
        $errors[] = 'Selected author does not exist.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO forum_posts (user_id, title, body, is_published)
             VALUES (:user_id, :title, :body, :is_published)'
        );
        $stmt->execute([
            ':user_id' => $selectedUserId,
            ':title' => $title,
            ':body' => $bodyHtml,
            ':is_published' => $isPublished,
        ]);

        header('Location: forum_homepage.php?created=1');
        exit;
    }
}

include __DIR__ . '/forum_post_create_view.php';

function getForumUsers(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT id, username FROM users ORDER BY username ASC');
    return $stmt->fetchAll();
}

function findForumUser(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT id, username FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $user = $stmt->fetch();

    return $user ?: null;
}


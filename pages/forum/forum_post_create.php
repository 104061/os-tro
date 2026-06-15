<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';

$pdo = DB::getConnection();
ForumAuth::startSession();
$currentUser = ForumAuth::requireLogin($pdo, 'forum_account_creation.php');
$errors = [];
$notice = '';
$title = '';
$bodyHtml = '';
$isPublished = 1;
$selectedUserId = (int) $currentUser['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim((string) ($_POST['title'] ?? ''));
    $bodyHtml = trim((string) ($_POST['body_html'] ?? ''));
    $isPublished = isset($_POST['is_published']) ? 1 : 0;

    if ($title === '') {
        $errors[] = 'Title is required.';
    }

    if (trim(preg_replace('/\s+/u', ' ', strip_tags($bodyHtml))) === '') {
        $errors[] = 'Body is required.';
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



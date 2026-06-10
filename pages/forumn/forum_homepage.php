<?php
require_once __DIR__ . '/../../lib/db.php';

$pdo = DB::getConnection();
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    try {
        if ($_POST['action'] === 'add_test_data') {
            addTestUserAndPost($pdo);
            $notice = 'Test user and test post added.';
        } elseif ($_POST['action'] === 'delete_test_data') {
            $deleted = deleteLatestTestUserAndPosts($pdo);
            $notice = $deleted > 0
                ? 'Latest test user and related posts deleted.'
                : 'No test user found to delete.';
        }
    } catch (Throwable $e) {
        $notice = 'Action failed: ' . $e->getMessage();
    }
}

$posts = getAllPosts($pdo);

function getAllPosts(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT fp.*, u.username FROM forum_posts fp JOIN users u ON fp.user_id = u.id ORDER BY fp.created_at DESC");

    return $stmt->fetchAll();

}

function addTestUserAndPost(PDO $pdo): void
{
    $uid = 'test_uid_' . bin2hex(random_bytes(4));
    $username = 'test_user_' . date('Ymd_His') . '_' . random_int(100, 999);
    $email = $username . '@example.com';
    $passwordHash = password_hash('test12345', PASSWORD_DEFAULT);

    $pdo->beginTransaction();

    try {
        $insertUser = $pdo->prepare('INSERT INTO users (uid, username, password_hash, email) VALUES (:uid, :username, :password_hash, :email)');
        $insertUser->execute([
            ':uid' => $uid,
            ':username' => $username,
            ':password_hash' => $passwordHash,
            ':email' => $email,
        ]);

        $userId = (int) $pdo->lastInsertId();

        $insertPost = $pdo->prepare('INSERT INTO forum_posts (user_id, title, body, is_published) VALUES (:user_id, :title, :body, :is_published)');
        $insertPost->execute([
            ':user_id' => $userId,
            ':title' => 'Test post ' . date('Y-m-d H:i:s'),
            ':body' => 'Auto-generated post for UI testing.',
            ':is_published' => 1,
        ]);

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function deleteLatestTestUserAndPosts(PDO $pdo): int
{
    $findUser = $pdo->query("SELECT id FROM users WHERE username LIKE 'test_user_%' ORDER BY id DESC LIMIT 1");
    $row = $findUser->fetch();

    if ($row === false) {
        return 0;
    }

    $deleteUser = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $deleteUser->execute([':id' => (int) $row['id']]);

    return $deleteUser->rowCount();
}














include("forum_homepage_view.php");
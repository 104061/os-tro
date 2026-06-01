<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/DbTestHelper.php';

function assertTrue(bool $condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, 'FAIL: ' . $message . PHP_EOL);
        exit(1);
    }
    echo 'OK: ' . $message . PHP_EOL;
}

DbTestHelper::resetTestDatabase();
$pdo = DbTestHelper::getTestConnection();

$user = DbTestHelper::seedUser(['username' => 'profile_tester']);
assertTrue($user['id'] > 0, 'user created');

$stmt = $pdo->prepare(
    'INSERT INTO profiles (user_id, display_name, bio, avatar_path, banner_path, theme_json)
     VALUES (:user_id, :display_name, :bio, NULL, NULL, NULL)'
);
$stmt->execute([
    ':user_id' => $user['id'],
    ':display_name' => 'Tester Profile',
    ':bio' => 'Test bio',
]);

$stmt = $pdo->prepare(
    'INSERT INTO forum_posts (user_id, title, body, is_published) VALUES (:user_id, :title, :body, 1)'
);
$stmt->execute([
    ':user_id' => $user['id'],
    ':title' => 'Hello world',
    ':body' => 'This is a test post.',
]);
$postId = (int) $pdo->lastInsertId();
assertTrue($postId > 0, 'post created');

$count = $pdo->query('SELECT COUNT(*) AS count FROM forum_posts')->fetch();
assertTrue((int) $count['count'] === 1, 'post count is 1');

echo 'All smoke tests passed.' . PHP_EOL;


<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';
require_once __DIR__ . '/../../lib/ForumMediaPaths.php';

$pdo = DB::getConnection();
ForumAuth::startSession();
$currentUser = ForumAuth::currentUser($pdo);
$headerAvatarUrl = ForumMediaPaths::forumHeaderAvatarUrl($currentUser);
$errors = [];
$notice = '';

$form = [
    'email' => '',
];

$csrfToken = getOrCreateLoginCsrfToken();

if ($currentUser !== null) {
    $notice = 'You are already signed in as @' . $currentUser['username'] . '.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $currentUser === null) {
    if (!hash_equals($csrfToken, (string) ($_POST['csrf_token'] ?? ''))) {
        $errors[] = 'Your session expired. Please refresh the page and try again.';
    }

    $form['email'] = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($form['email'] === '' || !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($password === '') {
        $errors[] = 'Password is required.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $form['email']]);
        $user = $stmt->fetch();

        if ($user === false || !password_verify($password, (string) $user['password_hash'])) {
            $errors[] = 'Invalid email address or password.';
        } else {
            ForumAuth::loginUser((int) $user['id']);
            header('Location: forum_homepage.php?logged_in=1');
            exit;
        }
    }
}

include __DIR__ . '/forum_login_view.php';

function getOrCreateLoginCsrfToken(): string
{
    $token = $_SESSION['forum_login_csrf'] ?? null;
    if (!is_string($token) || $token === '') {
        $token = bin2hex(random_bytes(32));
        $_SESSION['forum_login_csrf'] = $token;
    }

    return $token;
}


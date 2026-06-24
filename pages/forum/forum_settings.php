<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';
require_once __DIR__ . '/../../lib/ForumMediaPaths.php';

$pdo = DB::getConnection();
ForumAuth::startSession();

$currentUser = ForumAuth::currentUser($pdo);
if ($currentUser === null) {
    header('Location: forum_account_creation.php');
    exit;
}

$csrfToken = getOrCreateSettingsCsrfToken();
$userId = (int) $currentUser['id'];

$errors = [];
$notice = '';

$allowedThemes = ['aero', 'aqua', 'eco', 'miku', 'teto', 'neru', 'ussr'];

$currentTheme = isset($_COOKIE['forum_theme']) && in_array($_COOKIE['forum_theme'], $allowedThemes, true)
    ? (string) $_COOKIE['forum_theme']
    : 'aero';

$reduceMotion = (($_COOKIE['forum_reduce_motion'] ?? '0') === '1');
$compactMode = (($_COOKIE['forum_compact'] ?? '0') === '1');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrfToken, (string) ($_POST['csrf_token'] ?? ''))) {
        $errors[] = 'Your session expired. Please refresh the page and try again.';
    } else {
        $action = (string) ($_POST['settings_action'] ?? '');

        switch ($action) {
            case 'username':
                $result = handleUsernameChange(
                    $pdo,
                    $userId,
                    (string) ($_POST['username'] ?? '')
                );

                if ($result['success']) {
                    header('Location: forum_settings.php?saved=username');
                    exit;
                }

                $errors = $result['errors'];
                break;

            case 'password':
                $result = handlePasswordChange(
                    $pdo,
                    $userId,
                    (string) ($_POST['current_password'] ?? ''),
                    (string) ($_POST['new_password'] ?? ''),
                    (string) ($_POST['confirm_password'] ?? '')
                );

                if ($result['success']) {
                    header('Location: forum_settings.php?saved=password');
                    exit;
                }

                $errors = $result['errors'];
                break;

            case 'preferences':
                $theme = (string) ($_POST['theme'] ?? 'aero');
                if (!in_array($theme, $allowedThemes, true)) {
                    $theme = 'aero';
                }

                $reduce = isset($_POST['reduce_motion']) ? '1' : '0';
                $compact = isset($_POST['compact']) ? '1' : '0';

                $cookieOptions = [
                    'expires' => time() + 60 * 60 * 24 * 365,
                    'path' => '/',
                    'samesite' => 'Lax',
                ];

                setcookie('forum_theme', $theme, $cookieOptions);
                setcookie('forum_reduce_motion', $reduce, $cookieOptions);
                setcookie('forum_compact', $compact, $cookieOptions);

                header('Location: forum_settings.php?saved=preferences');
                exit;

            case 'logout':
                if (session_status() === PHP_SESSION_ACTIVE) {
                    $_SESSION = [];

                    if (ini_get('session.use_cookies')) {
                        $params = session_get_cookie_params();
                        setcookie(
                            session_name(),
                            '',
                            time() - 42000,
                            $params['path'] ?? '/',
                            $params['domain'] ?? '',
                            (bool) ($params['secure'] ?? false),
                            (bool) ($params['httponly'] ?? true)
                        );
                    }

                    session_destroy();
                }

                header('Location: forum_login.php?logged_out=1');
                exit;

            default:
                $errors[] = 'Unknown settings action.';
                break;
        }
    }
}

switch ((string) ($_GET['saved'] ?? '')) {
    case 'username':
        $notice = 'Your username has been updated.';
        break;

    case 'password':
        $notice = 'Your password has been changed.';
        break;

    case 'preferences':
        $notice = 'Your preferences have been saved.';
        break;
}

$currentUser = ForumAuth::currentUser($pdo) ?? $currentUser;
$currentUsername = (string) ($currentUser['username'] ?? 'username');
$headerAvatarUrl = ForumMediaPaths::forumHeaderAvatarUrl($currentUser);
$profileUrl = 'forum_profile.php';

require __DIR__ . '/forum_settings_view.php';

/**
 * @return array{success: bool, errors: array<int, string>}
 */
function handleUsernameChange(PDO $pdo, int $userId, string $rawUsername): array
{
    $username = trim($rawUsername);
    $errors = [];

    if ($username === '') {
        $errors[] = 'Username cannot be empty.';
    } elseif (mb_strlen($username) < 3 || mb_strlen($username) > 32) {
        $errors[] = 'Username must be between 3 and 32 characters.';
    } elseif (!preg_match('/^[A-Za-z0-9_.-]+$/', $username)) {
        $errors[] = 'Username may only contain letters, numbers, dots, underscores, or hyphens.';
    }

    if ($errors !== []) {
        return ['success' => false, 'errors' => $errors];
    }

    $check = $pdo->prepare(
        'SELECT COUNT(*) FROM users
         WHERE LOWER(username) = LOWER(:username) AND id != :user_id'
    );
    $check->execute([
        ':username' => $username,
        ':user_id' => $userId,
    ]);

    if ((int) $check->fetchColumn() > 0) {
        return ['success' => false, 'errors' => ['That username is already taken.']];
    }

    $update = $pdo->prepare('UPDATE users SET username = :username WHERE id = :user_id');
    $update->execute([
        ':username' => $username,
        ':user_id' => $userId,
    ]);

    $profileUpdate = $pdo->prepare('UPDATE profiles SET display_name = :display_name WHERE user_id = :user_id');
    $profileUpdate->execute([
        ':display_name' => $username,
        ':user_id' => $userId,
    ]);

    return ['success' => true, 'errors' => []];
}

/**
 * @return array{success: bool, errors: array<int, string>}
 */
function handlePasswordChange(
    PDO $pdo,
    int $userId,
    string $currentPassword,
    string $newPassword,
    string $confirmPassword
): array {
    $errors = [];

    if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
        $errors[] = 'All password fields are required.';
    }

    if ($newPassword !== '' && strlen($newPassword) < 8) {
        $errors[] = 'New password must be at least 8 characters long.';
    }

    if ($newPassword !== '' && (!preg_match('/[A-Za-z]/', $newPassword) || !preg_match('/\d/', $newPassword))) {
        $errors[] = 'New password must contain at least one letter and one number.';
    }

    if (!hash_equals($newPassword, $confirmPassword)) {
        $errors[] = 'Password confirmation does not match.';
    }

    if ($errors !== []) {
        return ['success' => false, 'errors' => $errors];
    }

    $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = :user_id LIMIT 1');
    $stmt->execute([':user_id' => $userId]);
    $hash = (string) $stmt->fetchColumn();

    if ($hash === '' || !password_verify($currentPassword, $hash)) {
        return ['success' => false, 'errors' => ['Your current password is incorrect.']];
    }

    if (password_verify($newPassword, $hash)) {
        return ['success' => false, 'errors' => ['New password must be different from your current password.']];
    }

    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);

    $update = $pdo->prepare('UPDATE users SET password_hash = :password_hash WHERE id = :user_id');
    $update->execute([
        ':password_hash' => $newHash,
        ':user_id' => $userId,
    ]);

    return ['success' => true, 'errors' => []];
}

function getOrCreateSettingsCsrfToken(): string
{
    $token = $_SESSION['forum_settings_csrf'] ?? null;

    if (!is_string($token) || $token === '') {
        $token = bin2hex(random_bytes(32));
        $_SESSION['forum_settings_csrf'] = $token;
    }

    return $token;
}

<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

/** @var PDO $pdo */
$currentUser = current_user($pdo);
$pageTitle = 'Register';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $displayName = trim($_POST['display_name'] ?? '');

    if ($username === '') {
        $errors[] = 'Username is required.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email is invalid.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username OR email = :email');
        $stmt->execute([':username' => $username, ':email' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'Username or email already exists.';
        }
    }

    if (!$errors) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $uid = bin2hex(random_bytes(8));

        $stmt = $pdo->prepare(
            'INSERT INTO users (uid, username, password_hash, email) VALUES (:uid, :username, :password_hash, :email)'
        );
        $stmt->execute([
            ':uid' => $uid,
            ':username' => $username,
            ':password_hash' => $passwordHash,
            ':email' => $email,
        ]);

        $userId = (int) $pdo->lastInsertId();
        $stmt = $pdo->prepare(
            'INSERT INTO profiles (user_id, display_name, bio, avatar_path, banner_path, theme_json)
             VALUES (:user_id, :display_name, NULL, NULL, NULL, NULL)'
        );
        $stmt->execute([
            ':user_id' => $userId,
            ':display_name' => $displayName !== '' ? $displayName : null,
        ]);

        $_SESSION['user_id'] = $userId;
        session_regenerate_id(true);
        redirect('index.php');
    }
}

include __DIR__ . '/_layout_top.php';
?>

<div class="card">
    <h2>Register test user</h2>
    <?php if ($errors): ?>
        <div class="error-list">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo h($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="form-row">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" required>
        </div>
        <div class="form-row">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" required>
        </div>
        <div class="form-row">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>
        </div>
        <div class="form-row">
            <label for="display_name">Display name (optional)</label>
            <input id="display_name" name="display_name" type="text">
        </div>
        <button class="button" type="submit">Create user</button>
    </form>
</div>

<?php include __DIR__ . '/_layout_bottom.php'; ?>

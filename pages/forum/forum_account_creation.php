<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';
require_once __DIR__ . '/../../lib/ForumMediaPaths.php';

$pdo = DB::getConnection();
ForumAuth::startSession();
$currentUser = ForumAuth::currentUser($pdo);
$csrfToken = getOrCreateCsrfToken();
$profileUrl = $currentUser !== null ? 'forum_profile.php' : 'forum_account_creation.php';
$headerAvatarUrl = ForumMediaPaths::forumHeaderAvatarUrl($currentUser);

$errors = [];
$notice = '';
$verificationSent = false;
$registrationComplete = false;
$isVerificationMode = false;

$form = [
    'username' => '',
    'email' => '',
    'verification_code' => '',
];

if ($currentUser !== null) {
    $notice = 'You are already signed in as @' . $currentUser['username'] . '.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $currentUser === null) {
    if (!hash_equals($csrfToken, (string) ($_POST['csrf_token'] ?? ''))) {
        $errors[] = 'Your session expired. Please refresh the page and try again.';
    }

    $form['username'] = trim((string) ($_POST['username'] ?? ''));
    $form['email'] = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
    $form['verification_code'] = preg_replace('/\D+/', '', (string) ($_POST['verification_code'] ?? '')) ?? '';
    $isVerificationStep = $form['verification_code'] !== '';
    $isVerificationMode = $isVerificationStep;

    $matchingPendingRegistration = findPendingRegistration($pdo, $form['username'], $form['email']);
    validateRegistrationInput($pdo, $form['username'], $form['email'], $password, $confirmPassword, $errors, $isVerificationStep, $matchingPendingRegistration);

    if (!$errors) {
        $existingPending = $matchingPendingRegistration;
        if ($existingPending !== null && !pendingRegistrationMatchesIdentity($existingPending, $form['username'], $form['email'])) {
            $errors[] = 'That username or email address already has a different pending verification request.';
        }
    }

    if (!$errors && $form['verification_code'] === '') {
        $verificationCode = generateVerificationCode();
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $sent = upsertPendingRegistration($pdo, $form['username'], $form['email'], $passwordHash, $verificationCode);

        if (!$sent) {
            $errors[] = 'We could not send the verification email. Please try again later.';
        } else {
            $verificationSent = true;
            $isVerificationMode = true;
            $notice = 'A verification code was sent to ' . $form['email'] . '. Enter the code below to finish creating your account.';
        }
    }

    if (!$errors && $form['verification_code'] !== '') {
        $pendingRegistration = findPendingRegistration($pdo, $form['username'], $form['email']);

        if ($pendingRegistration === null || !hash_equals((string) $pendingRegistration['username'], $form['username'])) {
            $errors[] = 'No pending verification was found for that username and email.';
        } elseif (isPendingRegistrationExpired($pendingRegistration)) {
            deletePendingRegistration((int) $pendingRegistration['id'], $pdo);
            $errors[] = 'Your verification code has expired. Please request a new one.';
        } elseif ((int) $pendingRegistration['attempts'] >= 5) {
            $errors[] = 'Too many incorrect verification attempts. Please request a new code.';
        } elseif (!password_verify($form['verification_code'], (string) $pendingRegistration['verification_code_hash'])) {
            incrementPendingAttempts((int) $pendingRegistration['id'], $pdo);
            $errors[] = 'The verification code is invalid.';
        } else {
            try {
                $userId = createVerifiedUser($pdo, $pendingRegistration);
                deletePendingRegistration((int) $pendingRegistration['id'], $pdo);
                ForumAuth::loginUser($userId);
                $registrationComplete = true;
                $notice = 'Your account has been created and verified successfully.';
                $form = [
                    'username' => '',
                    'email' => '',
                    'verification_code' => '',
                ];
                header('Location: forum_homepage.php?registered=1');
                exit;
            } catch (Throwable $exception) {
                $errors[] = 'We could not create your account. Please try again.';
            }
        }
    }

    if (!$isVerificationMode && $form['username'] !== '' && $form['email'] !== '') {
        $pendingForView = findPendingRegistration($pdo, $form['username'], $form['email']);
        if ($pendingForView !== null && pendingRegistrationMatchesIdentity($pendingForView, $form['username'], $form['email'])) {
            $isVerificationMode = true;
        }
    }
}

include __DIR__ . '/forum_account_creation_view.php';

function validateRegistrationInput(PDO $pdo, string $username, string $email, string $password, string $confirmPassword, array &$errors, bool $isVerificationStep = false, ?array $pendingRegistration = null): void
{
    if ($username === '') {
        $errors[] = 'Username is required.';
    } elseif (!preg_match('/^[A-Za-z0-9_.-]{3,32}$/', $username)) {
        $errors[] = 'Username must be 3 to 32 characters and may only contain letters, numbers, dots, underscores, or hyphens.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    $passwordRequired = !$isVerificationStep || $password !== '' || $confirmPassword !== '' || $pendingRegistration === null;

    if ($passwordRequired) {
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }

        if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
            $errors[] = 'Password must contain at least one letter and one number.';
        }

        if (!hash_equals($password, $confirmPassword)) {
            $errors[] = 'Password confirmation does not match.';
        }
    }

    if ($errors) {
        return;
    }

    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1');
    $stmt->execute([
        ':username' => $username,
        ':email' => $email,
    ]);

    if ($stmt->fetch() !== false) {
        $errors[] = 'That username or email address is already in use.';
    }
}

function getOrCreateCsrfToken(): string
{
    $token = $_SESSION['forum_account_csrf'] ?? null;
    if (!is_string($token) || $token === '') {
        $token = bin2hex(random_bytes(32));
        $_SESSION['forum_account_csrf'] = $token;
    }

    return $token;
}

function generateVerificationCode(): string
{
    return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

function upsertPendingRegistration(PDO $pdo, string $username, string $email, string $passwordHash, string $verificationCode): bool
{
    $codeHash = password_hash($verificationCode, PASSWORD_DEFAULT);
    $expiresAt = gmdate('Y-m-d H:i:s', time() + 15 * 60);

    $existing = findPendingRegistration($pdo, $username, $email);

    $pdo->beginTransaction();

    try {
        if ($existing !== null) {
            $stmt = $pdo->prepare(
                'UPDATE pending_registrations
                 SET username = :username,
                     email = :email,
                     password_hash = :password_hash,
                     verification_code_hash = :verification_code_hash,
                     attempts = 0,
                     code_expires_at = :code_expires_at,
                     updated_at = datetime(\'now\')
                 WHERE id = :id'
            );
            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password_hash' => $passwordHash,
                ':verification_code_hash' => $codeHash,
                ':code_expires_at' => $expiresAt,
                ':id' => (int) $existing['id'],
            ]);
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO pending_registrations (username, email, password_hash, verification_code_hash, attempts, code_expires_at)
                 VALUES (:username, :email, :password_hash, :verification_code_hash, 0, :code_expires_at)'
            );
            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password_hash' => $passwordHash,
                ':verification_code_hash' => $codeHash,
                ':code_expires_at' => $expiresAt,
            ]);
        }

        if (!sendVerificationEmail($email, $username, $verificationCode)) {
            $pdo->rollBack();
            return false;
        }

        $pdo->commit();
        return true;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        return false;
    }
}

function sendVerificationEmail(string $email, string $username, string $verificationCode): bool
{
    $fromAddress = getForumMailFromAddress();
    $subject = 'Os-Tro Archive forum verification code';
    $message = "Hello {$username},\n\n" .
        "Use the verification code below to finish creating your forum account:\n\n" .
        $verificationCode . "\n\n" .
        "This code expires in 15 minutes.\n\n" .
        "If you did not request this account, you can ignore this email.";

    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: Os-Tro Archive <' . $fromAddress . '>',
        'Reply-To: ' . $fromAddress,
        'X-Mailer: PHP/' . phpversion(),
    ];

    $sent = mail($email, $subject, $message, implode("\r\n", $headers));

    if (!$sent) {
        error_log('Forum verification mail() failed for ' . $email);
    }

    return $sent;
}

function getForumMailFromAddress(): string
{
    $configuredFrom = getenv('OSTRO_FORUM_MAIL_FROM');
    if (is_string($configuredFrom)) {
        $configuredFrom = trim($configuredFrom);
        if ($configuredFrom !== '' && filter_var($configuredFrom, FILTER_VALIDATE_EMAIL)) {
            return $configuredFrom;
        }
    }

    $host = (string) ($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '');
    $host = strtolower(trim(preg_replace('/:\d+$/', '', $host) ?? ''));

    if ($host !== '' && filter_var('no-reply@' . $host, FILTER_VALIDATE_EMAIL)) {
        return 'no-reply@' . $host;
    }

    return 'no-reply@localhost';
}

function findPendingRegistration(PDO $pdo, string $username, string $email): ?array
{
    $stmt = $pdo->prepare(
        'SELECT *
         FROM pending_registrations
         WHERE email = :email OR username = :username
         ORDER BY CASE WHEN email = :email AND username = :username THEN 0 ELSE 1 END, id ASC
         LIMIT 1'
    );
    $stmt->execute([
        ':email' => $email,
        ':username' => $username,
    ]);
    $pending = $stmt->fetch();

    return $pending ?: null;
}

function pendingRegistrationMatchesIdentity(array $pendingRegistration, string $username, string $email): bool
{
    return hash_equals((string) $pendingRegistration['username'], $username)
        && hash_equals((string) $pendingRegistration['email'], $email);
}

function isPendingRegistrationExpired(array $pendingRegistration): bool
{
    $expiresAt = strtotime((string) $pendingRegistration['code_expires_at']);
    if ($expiresAt === false) {
        return true;
    }

    return $expiresAt < time();
}

function incrementPendingAttempts(int $id, PDO $pdo): void
{
    $stmt = $pdo->prepare(
        'UPDATE pending_registrations
         SET attempts = attempts + 1,
             updated_at = datetime(\'now\')
         WHERE id = :id'
    );
    $stmt->execute([':id' => $id]);
}

function deletePendingRegistration(int $id, PDO $pdo): void
{
    $stmt = $pdo->prepare('DELETE FROM pending_registrations WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

function createVerifiedUser(PDO $pdo, array $pendingRegistration): int
{
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1');
        $stmt->execute([
            ':username' => $pendingRegistration['username'],
            ':email' => $pendingRegistration['email'],
        ]);

        if ($stmt->fetch() !== false) {
            throw new RuntimeException('User already exists.');
        }

        $uid = bin2hex(random_bytes(16));

        $stmt = $pdo->prepare(
            'INSERT INTO users (uid, username, password_hash, email)
             VALUES (:uid, :username, :password_hash, :email)'
        );
        $stmt->execute([
            ':uid' => $uid,
            ':username' => $pendingRegistration['username'],
            ':password_hash' => $pendingRegistration['password_hash'],
            ':email' => $pendingRegistration['email'],
        ]);

        $userId = (int) $pdo->lastInsertId();

        $stmt = $pdo->prepare(
            'INSERT INTO profiles (user_id, display_name, bio, avatar_path, banner_path, theme_json)
             VALUES (:user_id, :display_name, NULL, NULL, NULL, NULL)'
        );
        $stmt->execute([
            ':user_id' => $userId,
            ':display_name' => $pendingRegistration['username'],
        ]);

        $pdo->commit();
        return $userId;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}


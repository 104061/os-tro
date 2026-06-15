<?php
require_once __DIR__ . '/../lib/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo '<!doctype html><html lang="en"><head><meta charset="UTF-8"><title>forum</title></head><body>';
    echo '<p>Gebruik het formulier om te versturen.</p>';
    echo '<p><a href="form.php">Terug</a></p>';
    echo '</body></html>';
    exit;
}

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '') {
    $errors[] = 'Gebruikersnaam is verplicht.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'E-mail is ongeldig.';
}

if (strlen($password) < 8) {
    $errors[] = 'Wachtwoord moet minstens 8 tekens zijn.';
}

if ($errors) {
    echo '<!doctype html><html lang="en"><head><meta charset="UTF-8"><title>forum</title></head><body>';
    echo '<ul>';
    foreach ($errors as $error) {
        echo '<li>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</li>';
    }
    echo '</ul>';
    echo '<p><a href="form.php">Terug</a></p>';
    echo '</body></html>';
    exit;
}

try {
    $pdo = DB::getConnection();
    $uid = bin2hex(random_bytes(8));
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare('INSERT INTO users (uid, username, password_hash, email) VALUES (:uid, :username, :password_hash, :email)');
    $stmt->execute([
        ':uid' => $uid,
        ':username' => $username,
        ':password_hash' => $passwordHash,
        ':email' => $email,
    ]);

    echo '<!doctype html><html lang="en"><head><meta charset="UTF-8"><title>forum</title></head><body>';
    echo '<p>Gebruiker toegevoegd.</p>';
    echo '<p><a href="form.php">Terug</a></p>';
    echo '</body></html>';
} catch (Exception $e) {
    echo '<!doctype html><html lang="en"><head><meta charset="UTF-8"><title>forum</title></head><body>';
    echo '<p>Database fout: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p><a href="form.php">Terug</a></p>';
    echo '</body></html>';
}

<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/DbTestHelper.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$pdo = DbTestHelper::getTestConnection();

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function require_login(PDO $pdo): array
{
    if (empty($_SESSION['user_id'])) {
        redirect('login.php');
    }

    $user = current_user($pdo);
    if ($user === null) {
        $_SESSION = [];
        session_destroy();
        redirect('login.php');
    }

    return $user;
}

function current_user(PDO $pdo): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $stmt = $pdo->prepare(
        'SELECT users.*, profiles.display_name, profiles.bio, profiles.avatar_path, profiles.banner_path
         FROM users
         LEFT JOIN profiles ON profiles.user_id = users.id
         WHERE users.id = :id'
    );
    $stmt->execute([':id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function asset_url(string $relativePath): string
{
    $relativePath = ltrim($relativePath, '/');
    return '../' . $relativePath;
}

function upload_base_dir(): string
{
    return __DIR__ . '/../media/uploads/test_profiles';
}

function upload_public_base(): string
{
    return 'media/uploads/test_profiles';
}

function ensure_dir(string $dir): void
{
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

function normalize_files_array(array $files): array
{
    if (!is_array($files['name'])) {
        return [$files];
    }

    $normalized = [];
    foreach ($files['name'] as $index => $name) {
        $normalized[] = [
            'name' => $name,
            'type' => $files['type'][$index] ?? '',
            'tmp_name' => $files['tmp_name'][$index] ?? '',
            'error' => $files['error'][$index] ?? UPLOAD_ERR_NO_FILE,
            'size' => $files['size'][$index] ?? 0,
        ];
    }

    return $normalized;
}

function save_uploaded_image(array $file, string $subdir, ?int $ownerId = null): ?array
{
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed.');
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('File too large (max 5MB).');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']) ?: '';
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Invalid image type.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $scopedSubdir = $subdir;
    if ($ownerId !== null) {
        $scopedSubdir = $subdir . '/user_' . $ownerId;
    }
    $targetDir = upload_base_dir() . '/' . $scopedSubdir;
    ensure_dir($targetDir);

    $targetPath = $targetDir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        throw new RuntimeException('Failed to move upload.');
    }

    $relativePath = upload_public_base() . '/' . $scopedSubdir . '/' . $filename;
    $sizeBytes = (int) filesize($targetPath);
    $dimensions = @getimagesize($targetPath) ?: [null, null];

    return [
        'path' => $relativePath,
        'mime' => $mime,
        'size' => $sizeBytes,
        'width' => $dimensions[0] ?? null,
        'height' => $dimensions[1] ?? null,
    ];
}

function clear_uploads(): void
{
    $base = upload_base_dir();
    if (!is_dir($base)) {
        return;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );

    foreach ($iterator as $item) {
        if ($item->isDir()) {
            rmdir($item->getPathname());
        } else {
            unlink($item->getPathname());
        }
    }
}


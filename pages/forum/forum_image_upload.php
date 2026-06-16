<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';
require_once __DIR__ . '/../../lib/ForumMediaPaths.php';

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$pdo = DB::getConnection();
ForumAuth::startSession();
if (ForumAuth::currentUser($pdo) === null) {
    http_response_code(401);
    echo json_encode(['error' => 'You must be logged in to upload images.']);
    exit;
}

// Validate file exists
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['error' => 'No image provided or upload error']);
    exit;
}

$file = $_FILES['image'];
$fileInfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = (string) $fileInfo->file($file['tmp_name']);

// Validate file is an image
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
if (!in_array($mimeType, $allowedTypes, true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid file type. Only images allowed.']);
    exit;
}

// Validate file size (max 5MB)
$maxSize = 5 * 1024 * 1024;
if ($file['size'] > $maxSize) {
    http_response_code(400);
    echo json_encode(['error' => 'File too large. Max 5MB allowed.']);
    exit;
}

// Create upload directory path
ForumMediaPaths::ensureDirectories();
$uploadDir = ForumMediaPaths::absoluteDir(ForumMediaPaths::TYPE_POST);

// Generate unique filename to avoid conflicts
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$uniqueName = time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
$filePath = $uploadDir . '/' . $uniqueName;

// Move uploaded file
if (!move_uploaded_file($file['tmp_name'], $filePath)) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save image']);
    exit;
}

// Return relative path for web access
$storedPath = ForumMediaPaths::storedPath(ForumMediaPaths::TYPE_POST, $uniqueName);
$webPath = ForumMediaPaths::forumPagePathFromStored($storedPath);
echo json_encode([
    'success' => true,
    'stored_path' => $storedPath,
    'path' => $webPath,
    'filename' => $uniqueName,
]);


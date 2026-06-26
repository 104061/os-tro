<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';
require_once __DIR__ . '/../../lib/ForumMediaPaths.php';
require_once __DIR__ . '/../../lib/ForumCsrf.php';
require_once __DIR__ . '/../../lib/ForumRateLimit.php';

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

// CSRF: accept either header (X-CSRF-Token) or POST field for fetch() callers.
$providedToken = (string) ($_SERVER['HTTP_X_CSRF_TOKEN']
    ?? $_POST['csrf_token']
    ?? '');
if (!ForumCsrf::validate('post_create', $providedToken)) {
    http_response_code(403);
    echo json_encode(['error' => 'Invalid CSRF token. Please refresh the page.']);
    exit;
}

// Throttle: max 20 image uploads per minute per session.
if (!ForumRateLimit::check('image_upload', 20, 60)) {
    http_response_code(429);
    echo json_encode(['error' => 'You are uploading images too quickly. Please wait a moment.']);
    exit;
}

// Validate file exists
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['error' => 'No image provided or upload error']);
    exit;
}

$file = $_FILES['image'];

if (!is_uploaded_file((string) ($file['tmp_name'] ?? ''))) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid upload payload']);
    exit;
}

$fileInfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = (string) $fileInfo->file($file['tmp_name']);

// Validate file is an image — and derive the file extension from the MIME
// rather than the user-supplied filename (which can lie).
$mimeToExt = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/gif'  => 'gif',
    'image/webp' => 'webp',
];
if (!isset($mimeToExt[$mimeType])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid file type. Only JPG, PNG, GIF or WEBP allowed.']);
    exit;
}

// Validate file size (1 byte … 5 MB)
$maxSize = 5 * 1024 * 1024;
if ((int) $file['size'] <= 0 || (int) $file['size'] > $maxSize) {
    http_response_code(400);
    echo json_encode(['error' => 'File too large. Max 5MB allowed.']);
    exit;
}

// Create upload directory path
ForumMediaPaths::ensureDirectories();
$uploadDir = ForumMediaPaths::absoluteDir(ForumMediaPaths::TYPE_POST);

// Generate unique filename to avoid conflicts (extension from MIME, not user input)
$uniqueName = time() . '_' . bin2hex(random_bytes(8)) . '.' . $mimeToExt[$mimeType];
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


<?php
declare(strict_types=1);

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Validate file exists
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['error' => 'No image provided or upload error']);
    exit;
}

$file = $_FILES['image'];
$mimeType = $file['type'];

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
$uploadDir = __DIR__ . '/../../media/uploads/forum_posts';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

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
$webPath = '/media/uploads/forum_posts/' . $uniqueName;
echo json_encode([
    'success' => true,
    'path' => $webPath,
    'filename' => $uniqueName,
]);


<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';
require_once __DIR__ . '/../../lib/ForumMediaPaths.php';

$pdo = DB::getConnection();
ForumAuth::startSession();
$currentUser = ForumAuth::currentUser($pdo);

$requestedUserId = (int) ($_GET['user_id'] ?? 0);
$targetUserId = $requestedUserId > 0
    ? $requestedUserId
    : (int) ($currentUser['id'] ?? 0);
$isOwnProfile = $currentUser !== null && (int) $currentUser['id'] === $targetUserId;

$uploadError = '';
$uploadNotice = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['profile_upload_target'])) {
    if (!$isOwnProfile) {
        http_response_code(403);
        exit('You can only edit your own profile images.');
    }

    $uploadTarget = (string) $_POST['profile_upload_target'];
    $result = handleProfileImageUpload($pdo, (int) $currentUser['id'], $uploadTarget, $_FILES['profile_image'] ?? null);
    if ($result['success']) {
        header('Location: forum_profile.php?updated=' . urlencode($uploadTarget));
        exit;
    }

    $uploadError = (string) $result['error'];
}

$updatedTarget = (string) ($_GET['updated'] ?? '');
if ($updatedTarget === 'avatar') {
    $uploadNotice = 'Profile avatar updated.';
} elseif ($updatedTarget === 'banner') {
    $uploadNotice = 'Profile banner updated.';
}

if ($targetUserId <= 0) {
    header('Location: forum_posts.php');
    exit;
}

/** @var array<string, mixed> $profile */
/** @var array<int, array<string, mixed>> $popularPosts */
/** @var array<int, array<string, mixed>> $recentPosts */
/** @var string $profileUrl */
/** @var string $headerAvatarUrl */

$profile = loadForumProfile($pdo, $targetUserId);
if ($profile === null) {
    http_response_code(404);
    exit('Profile not found.');
}

$popularPosts = loadForumProfilePosts($pdo, $targetUserId, 'popular');
$recentPosts = loadForumProfilePosts($pdo, $targetUserId, 'recent');
$profileUrl = $currentUser !== null ? 'forum_profile.php' : 'forum_account_creation.php';
$headerAvatarUrl = ForumMediaPaths::forumHeaderAvatarUrl($currentUser);

$profile = $profile ?? [
    'username' => 'username',
    'avatar_url' => '../../media/images/Form/defaltProfile.png',
    'posts_count' => 0,
    'likes_count' => 0,
    'created_at' => 'Account created: --/--/----',
];


$popularPosts = $popularPosts ?? [];
$recentPosts = $recentPosts ?? [];
$profileUrl = $profileUrl ?? 'forum_profile.php';
$headerAvatarUrl = $headerAvatarUrl ?? ($profile['avatar_url'] ?? '../../media/images/Form/defaltProfile.png');

function loadForumProfile(PDO $pdo, int $userId): ?array
{
    $stmt = $pdo->prepare(
        'SELECT u.username, u.created_at, p.avatar_path, p.banner_path
         FROM users u
         LEFT JOIN profiles p ON p.user_id = u.id
         WHERE u.id = :user_id
         LIMIT 1'
    );
    $stmt->execute([':user_id' => $userId]);
    $row = $stmt->fetch();

    if ($row === false) {
        return null;
    }

    $postsCountStmt = $pdo->prepare('SELECT COUNT(*) FROM forum_posts WHERE user_id = :user_id');
    $postsCountStmt->execute([':user_id' => $userId]);
    $postsCount = (int) $postsCountStmt->fetchColumn();

    $engagementStmt = $pdo->prepare(
        'SELECT COUNT(fc.id)
         FROM forum_comments fc
         INNER JOIN forum_posts fp ON fp.id = fc.post_id
         WHERE fp.user_id = :user_id'
    );
    $engagementStmt->execute([':user_id' => $userId]);
    $likesCount = (int) $engagementStmt->fetchColumn();

    return [
        'username' => (string) ($row['username'] ?? 'username'),
        'avatar_url' => ForumMediaPaths::forumAvatarUrlFromPath((string) ($row['avatar_path'] ?? '')),
        'banner_url' => forumProfileMediaUrlFromPath((string) ($row['banner_path'] ?? '')),
        'posts_count' => $postsCount,
        'likes_count' => $likesCount,
        'created_at' => forumProfileCreatedLabel((string) ($row['created_at'] ?? '')),
    ];
}

function loadForumProfilePosts(PDO $pdo, int $userId, string $mode): array
{
    $orderClause = $mode === 'popular'
        ? 'comment_count DESC, fp.created_at DESC, fp.id DESC'
        : 'fp.created_at DESC, fp.id DESC';

    $stmt = $pdo->prepare(
        'SELECT fp.id,
                fp.title,
                fp.created_at,
                p.avatar_path,
                MIN(fpm.media_path) AS media_path,
                COUNT(DISTINCT fc.id) AS comment_count
         FROM forum_posts fp
         LEFT JOIN profiles p ON p.user_id = fp.user_id
         LEFT JOIN forum_post_media fpm ON fpm.post_id = fp.id
         LEFT JOIN forum_comments fc ON fc.post_id = fp.id
         WHERE fp.user_id = :user_id
         GROUP BY fp.id, fp.title, fp.created_at, p.avatar_path
         ORDER BY ' . $orderClause . '
         LIMIT 3'
    );
    $stmt->execute([':user_id' => $userId]);

    $rows = $stmt->fetchAll();
    foreach ($rows as &$row) {
        $row['avatar_url'] = ForumMediaPaths::forumAvatarUrlFromPath((string) ($row['avatar_path'] ?? ''));
        $row['image_url'] = forumProfileMediaUrlFromPath((string) ($row['media_path'] ?? ''));
        $row['tag'] = $mode === 'popular' ? 'Popular' : 'Recent';
    }
    unset($row);

    return $rows;
}

function forumProfileCreatedLabel(string $value): string
{
    $value = trim($value);
    if ($value === '') {
        return 'Account created: --/--/----';
    }

    $timestamp = strtotime($value);
    if ($timestamp === false) {
        return 'Account created: --/--/----';
    }

    return 'Account created: ' . date('d/m/Y', $timestamp);
}

function forumProfileMediaUrlFromPath(?string $path): string
{
    $raw = trim((string) $path);
    if ($raw === '') {
        return '';
    }

    if (strpos($raw, '../../') === 0) {
        return $raw;
    }

    $normalizedStored = ForumMediaPaths::normalizeStoredPathFromHtml($raw);
    if ($normalizedStored !== null) {
        return ForumMediaPaths::forumPagePathFromStored($normalizedStored);
    }

    return '';
}

function forumProfileCardImage(?string $value): string
{
    $value = trim((string) $value);
    return $value !== '' ? $value : '../../media/images/aero.png';
}

function handleProfileImageUpload(PDO $pdo, int $userId, string $target, $file): array
{
    $targetConfig = [
        'avatar' => ['column' => 'avatar_path', 'type' => ForumMediaPaths::TYPE_AVATAR],
        'banner' => ['column' => 'banner_path', 'type' => ForumMediaPaths::TYPE_BANNER],
    ];

    if (!isset($targetConfig[$target])) {
        return ['success' => false, 'error' => 'Unknown upload target.'];
    }

    if (!is_array($file) || (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Please choose an image file first.'];
    }

    $tmpPath = (string) ($file['tmp_name'] ?? '');
    if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
        return ['success' => false, 'error' => 'Invalid upload payload.'];
    }

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = (string) $fileInfo->file($tmpPath);
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];
    if (!isset($allowedTypes[$mimeType])) {
        return ['success' => false, 'error' => 'Invalid image type. Use JPG, PNG, GIF, or WEBP.'];
    }

    $maxSize = 5 * 1024 * 1024;
    if ((int) ($file['size'] ?? 0) <= 0 || (int) ($file['size'] ?? 0) > $maxSize) {
        return ['success' => false, 'error' => 'Image must be between 1 byte and 5MB.'];
    }

    ForumMediaPaths::ensureDirectories();
    $config = $targetConfig[$target];
    $uploadDir = ForumMediaPaths::absoluteDir($config['type']);
    $uniqueName = time() . '_' . bin2hex(random_bytes(8)) . '.' . $allowedTypes[$mimeType];
    $absolutePath = $uploadDir . DIRECTORY_SEPARATOR . $uniqueName;

    if (!move_uploaded_file($tmpPath, $absolutePath)) {
        return ['success' => false, 'error' => 'Failed to store uploaded image.'];
    }

    $storedPath = ForumMediaPaths::storedPath($config['type'], $uniqueName);
    $column = $config['column'];
    $sql = "INSERT INTO profiles (user_id, {$column}, created_at, updated_at)
            VALUES (:user_id, :stored_path, datetime('now'), datetime('now'))
            ON CONFLICT(user_id) DO UPDATE SET {$column} = excluded.{$column}, updated_at = datetime('now')";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':user_id' => $userId,
        ':stored_path' => $storedPath,
    ]);

    return ['success' => true, 'error' => ''];
}
require __DIR__ . '/forum_profile_view.php';

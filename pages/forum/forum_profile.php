<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';
require_once __DIR__ . '/../../lib/ForumMediaPaths.php';
require_once __DIR__ . '/../../lib/ForumTheme.php';
require_once __DIR__ . '/../../lib/ForumCsrf.php';

$pdo = DB::getConnection();
ForumAuth::startSession();
$currentUser = ForumAuth::currentUser($pdo);
$csrfToken = ForumCsrf::token('profile');

$requestedUserId = (int) ($_GET['user_id'] ?? 0);
$targetUserId = $requestedUserId > 0
    ? $requestedUserId
    : (int) ($currentUser['id'] ?? 0);
$isOwnProfile = $currentUser !== null && (int) $currentUser['id'] === $targetUserId;

$uploadError = '';
$uploadNotice = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!ForumCsrf::validate('profile', (string) ($_POST['csrf_token'] ?? ''))) {
        $uploadError = 'Your session expired. Please refresh and try again.';
    } elseif (isset($_POST['profile_upload_target'])) {
        if (!$isOwnProfile) {
            http_response_code(403);
            exit('You can only edit your own profile images.');
        }

        $uploadTarget = (string) $_POST['profile_upload_target'];
        $result = handleProfileImageUpload($pdo, (int) $currentUser['id'], $uploadTarget, $_FILES['profile_image'] ?? null);
        if ($result['success']) {
            header('Location: ' . buildForumProfileRedirectUrl($targetUserId, ['updated' => $uploadTarget]));
            exit;
        }

        $uploadError = (string) $result['error'];
    } elseif (isset($_POST['profile_update_field'])) {
        if (!$isOwnProfile) {
            http_response_code(403);
            exit('You can only edit your own profile.');
        }

        $field = (string) $_POST['profile_update_field'];
        $result = handleForumProfileFieldUpdate($pdo, (int) $currentUser['id'], $field, $_POST);
        if ($result['success']) {
            header('Location: ' . buildForumProfileRedirectUrl($targetUserId, ['updated' => $field]));
            exit;
        }

        $uploadError = (string) $result['error'];
    }
}

$updatedTarget = (string) ($_GET['updated'] ?? '');
if ($updatedTarget === 'avatar') {
    $uploadNotice = 'Profile avatar updated.';
} elseif ($updatedTarget === 'banner') {
    $uploadNotice = 'Profile banner updated.';
} elseif ($updatedTarget === 'bio') {
    $uploadNotice = 'Bio saved.';
} elseif ($updatedTarget === 'accent') {
    $uploadNotice = 'Accent colour updated.';
} elseif ($updatedTarget === 'pinned_post') {
    $uploadNotice = 'Pinned post updated.';
} elseif ($updatedTarget === 'colors') {
    $uploadNotice = 'Colours saved.';
}

if ($targetUserId <= 0) {
    header('Location: forum_posts.php');
    exit;
}

/** @var array<string, mixed> $profile */
/** @var array<int, array<string, mixed>> $popularPosts */
/** @var array<int, array<string, mixed>> $recentPosts */
/** @var array<int, array<string, mixed>> $availablePinPosts */
/** @var string $profileUrl */
/** @var string $headerAvatarUrl */

$profile = loadForumProfile($pdo, $targetUserId);
if ($profile === null) {
    http_response_code(404);
    exit('Profile not found.');
}

$popularPosts = loadForumProfilePosts($pdo, $targetUserId, 'popular');
$recentPosts = loadForumProfilePosts($pdo, $targetUserId, 'recent');
$availablePinPosts = $isOwnProfile ? loadForumProfilePinOptions($pdo, $targetUserId) : [];
$profileUrl = $currentUser !== null ? 'forum_profile.php' : 'forum_account_creation.php';
$headerAvatarUrl = ForumMediaPaths::forumHeaderAvatarUrl($currentUser);

$profile = $profile ?? [
    'username' => 'username',
    'avatar_url' => '../../media/images/Form/defaltProfile.png',
    'posts_count' => 0,
    'likes_count' => 0,
    'created_at' => 'Account created: --/--/----',
    'bio' => '',
    'accent' => '#4f8dff',
    'accent_dark' => '#4378d9',
    'pinned_post_id' => 0,
    'pinned_post' => null,
    'colors' => ['body_bg' => '', 'bg_start' => '', 'bg_end' => '', 'card_bg' => '', 'text_color' => '', 'muted_color' => '', 'sidebar_bg' => ''],
];

$popularPosts = $popularPosts ?? [];
$recentPosts = $recentPosts ?? [];
$availablePinPosts = $availablePinPosts ?? [];
$profileUrl = $profileUrl ?? 'forum_profile.php';
$headerAvatarUrl = $headerAvatarUrl ?? ($profile['avatar_url'] ?? '../../media/images/Form/defaltProfile.png');

function ensureForumProfileSchema(PDO $pdo): void
{
    // Schema migrations now live in DB::ensureRuntimeSchema(); this stub
    // is kept only so older includes don't break before they're updated.
}

function loadForumProfile(PDO $pdo, int $userId): ?array
{
    $stmt = $pdo->prepare(
        'SELECT u.username,
                u.created_at,
                p.avatar_path,
                p.banner_path,
                p.bio,
                p.theme_json,
                p.pinned_post_id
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

    $theme = forumProfileDecodeThemeJson((string) ($row['theme_json'] ?? ''));
    $accent = forumProfileHexColorOrDefault((string) ($theme['accent'] ?? ''), '#4f8dff');
    $pinnedPostId = (int) ($row['pinned_post_id'] ?? 0);

    $colorFields = ['body_bg', 'bg_start', 'bg_end', 'card_bg', 'text_color', 'muted_color', 'sidebar_bg'];
    $colors = [];
    foreach ($colorFields as $cf) {
        $colors[$cf] = forumProfileHexColorOrDefault((string) ($theme[$cf] ?? ''), '');
    }

    return [
        'username' => (string) ($row['username'] ?? 'username'),
        'bio' => trim((string) ($row['bio'] ?? '')),
        'avatar_url' => ForumMediaPaths::forumAvatarUrlFromPath((string) ($row['avatar_path'] ?? '')),
        'banner_url' => forumProfileMediaUrlFromPath((string) ($row['banner_path'] ?? '')),
        'posts_count' => $postsCount,
        'likes_count' => $likesCount,
        'created_at' => forumProfileCreatedLabel((string) ($row['created_at'] ?? '')),
        'accent' => $accent,
        'accent_dark' => forumProfileDarkenHexColor($accent, 0.15),
        'pinned_post_id' => $pinnedPostId,
        'pinned_post' => $pinnedPostId > 0 ? loadPinnedForumProfilePost($pdo, $userId, $pinnedPostId) : null,
        'colors' => $colors,
    ];
}

function loadPinnedForumProfilePost(PDO $pdo, int $userId, int $postId): ?array
{
    $stmt = $pdo->prepare(
        'SELECT fp.id,
                fp.title,
                (SELECT fpm.media_path
                 FROM forum_post_media fpm
                 WHERE fpm.post_id = fp.id
                 ORDER BY fpm.id ASC
                 LIMIT 1) AS media_path
         FROM forum_posts fp
         WHERE fp.id = :post_id
           AND fp.user_id = :user_id
         LIMIT 1'
    );
    $stmt->execute([
        ':post_id' => $postId,
        ':user_id' => $userId,
    ]);
    $row = $stmt->fetch();

    if ($row === false) {
        return null;
    }

    $row['image_url'] = forumProfileMediaUrlFromPath((string) ($row['media_path'] ?? ''));
    return $row;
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
                (SELECT fpm.media_path
                 FROM forum_post_media fpm
                 WHERE fpm.post_id = fp.id
                 ORDER BY fpm.id ASC
                 LIMIT 1) AS media_path,
                (SELECT COUNT(*)
                 FROM forum_comments fc
                 WHERE fc.post_id = fp.id) AS comment_count
         FROM forum_posts fp
         LEFT JOIN profiles p ON p.user_id = fp.user_id
         WHERE fp.user_id = :user_id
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

function loadForumProfilePinOptions(PDO $pdo, int $userId): array
{
    $stmt = $pdo->prepare(
        'SELECT id, title
         FROM forum_posts
         WHERE user_id = :user_id
         ORDER BY created_at DESC, id DESC'
    );
    $stmt->execute([':user_id' => $userId]);
    return $stmt->fetchAll();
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

function forumProfileDecodeThemeJson(string $value): array
{
    $value = trim($value);
    if ($value === '') {
        return [];
    }

    $decoded = json_decode($value, true);
    return is_array($decoded) ? $decoded : [];
}

function forumProfileHexColorOrDefault(string $value, string $default): string
{
    $value = trim($value);
    return preg_match('/^#[0-9a-fA-F]{6}$/', $value) === 1
        ? strtolower($value)
        : strtolower($default);
}

function forumProfileDarkenHexColor(string $hexColor, float $amount): string
{
    $hex = ltrim(forumProfileHexColorOrDefault($hexColor, '#4f8dff'), '#');
    $amount = max(0.0, min(1.0, $amount));

    $channels = [
        hexdec(substr($hex, 0, 2)),
        hexdec(substr($hex, 2, 2)),
        hexdec(substr($hex, 4, 2)),
    ];

    foreach ($channels as &$channel) {
        $channel = (int) max(0, min(255, round($channel * (1 - $amount))));
    }
    unset($channel);

    return sprintf('#%02x%02x%02x', $channels[0], $channels[1], $channels[2]);
}

function buildForumProfileRedirectUrl(int $targetUserId, array $params = []): string
{
    $query = array_merge(['user_id' => $targetUserId], $params);
    return 'forum_profile.php?' . http_build_query($query);
}

function handleForumProfileFieldUpdate(PDO $pdo, int $userId, string $field, array $payload): array
{
    if ($field === 'bio') {
        $bio = trim((string) ($payload['bio_value'] ?? ''));
        if (mb_strlen($bio) > 160) {
            return ['success' => false, 'error' => 'Bio is too long (max 160 characters).'];
        }

        persistForumProfileField($pdo, $userId, 'bio', $bio === '' ? null : $bio);
        return ['success' => true, 'error' => ''];
    }

    if ($field === 'accent') {
        $accent = forumProfileHexColorOrDefault((string) ($payload['accent_value'] ?? ''), '');
        if ($accent === '') {
            return ['success' => false, 'error' => 'Choose a valid accent colour.'];
        }

        $profileStmt = $pdo->prepare('SELECT theme_json FROM profiles WHERE user_id = :user_id LIMIT 1');
        $profileStmt->execute([':user_id' => $userId]);
        $existingThemeJson = (string) ($profileStmt->fetchColumn() ?: '');
        $theme = forumProfileDecodeThemeJson($existingThemeJson);
        $theme['accent'] = $accent;

        persistForumProfileField($pdo, $userId, 'theme_json', json_encode($theme, JSON_UNESCAPED_SLASHES));
        return ['success' => true, 'error' => ''];
    }

    if ($field === 'pinned_post') {
        $postId = (int) ($payload['post_id'] ?? 0);
        if ($postId > 0) {
            $stmt = $pdo->prepare(
                'SELECT id
                 FROM forum_posts
                 WHERE id = :post_id AND user_id = :user_id
                 LIMIT 1'
            );
            $stmt->execute([
                ':post_id' => $postId,
                ':user_id' => $userId,
            ]);
            if ($stmt->fetch() === false) {
                return ['success' => false, 'error' => 'You can only pin one of your own posts.'];
            }
        }

        persistForumProfileField($pdo, $userId, 'pinned_post_id', $postId > 0 ? $postId : null);
        return ['success' => true, 'error' => ''];
    }

    if ($field === 'colors') {
        $allowedColorFields = ['body_bg', 'bg_start', 'bg_end', 'card_bg', 'text_color', 'muted_color', 'sidebar_bg'];
        $profileStmt = $pdo->prepare('SELECT theme_json FROM profiles WHERE user_id = :user_id LIMIT 1');
        $profileStmt->execute([':user_id' => $userId]);
        $existingThemeJson = (string) ($profileStmt->fetchColumn() ?: '');
        $theme = forumProfileDecodeThemeJson($existingThemeJson);

        foreach ($allowedColorFields as $colorField) {
            $val = forumProfileHexColorOrDefault((string) ($payload[$colorField] ?? ''), '');
            if ($val !== '') {
                $theme[$colorField] = $val;
            }
        }

        persistForumProfileField($pdo, $userId, 'theme_json', json_encode($theme, JSON_UNESCAPED_SLASHES));
        return ['success' => true, 'error' => ''];
    }

    return ['success' => false, 'error' => 'Unknown profile update field.'];
}

function persistForumProfileField(PDO $pdo, int $userId, string $column, $value): void
{
    $allowedColumns = ['bio', 'theme_json', 'pinned_post_id'];
    if (!in_array($column, $allowedColumns, true)) {
        throw new InvalidArgumentException('Unsupported profile column.');
    }

    $sql = "INSERT INTO profiles (user_id, {$column}, created_at, updated_at)
            VALUES (:user_id, :value, datetime('now'), datetime('now'))
            ON CONFLICT(user_id) DO UPDATE SET {$column} = excluded.{$column}, updated_at = datetime('now')";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
    if ($value === null) {
        $stmt->bindValue(':value', null, PDO::PARAM_NULL);
    } elseif ($column === 'pinned_post_id') {
        $stmt->bindValue(':value', (int) $value, PDO::PARAM_INT);
    } else {
        $stmt->bindValue(':value', (string) $value, PDO::PARAM_STR);
    }
    $stmt->execute();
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

$currentTheme = isset($_COOKIE['forum_theme']) && in_array($_COOKIE['forum_theme'], ['aero','aqua','eco','miku','teto','neru','ussr'], true)
    ? (string) $_COOKIE['forum_theme'] : 'aero';

require __DIR__ . '/forum_profile_view.php';

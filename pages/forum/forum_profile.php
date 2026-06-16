<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';
require_once __DIR__ . '/../../lib/ForumMediaPaths.php';

$pdo = DB::getConnection();
ForumAuth::startSession();
$currentUser = ForumAuth::requireLogin($pdo, 'forum_login.php');
$profileUrl = 'forum_profile.php';
$headerAvatarUrl = ForumMediaPaths::forumHeaderAvatarUrl($currentUser);
$notice = 'Update your profile picture below.';
$errors = [];
$csrfToken = getOrCreateProfileCsrfToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_avatar'])) {
	if (!hash_equals($csrfToken, (string) ($_POST['csrf_token'] ?? ''))) {
		$errors[] = 'Your session expired. Please refresh and try again.';
	} else {
		$avatarStoredPath = handleAvatarUpload($_FILES['avatar'] ?? null, (int) $currentUser['id'], $errors);

		if ($avatarStoredPath !== null && !$errors) {
			upsertProfileAvatar($pdo, (int) $currentUser['id'], (string) $currentUser['username'], $avatarStoredPath);
			header('Location: forum_profile.php?avatar_updated=1');
			exit;
		}
	}
}

if (isset($_GET['avatar_updated'])) {
	$notice = 'Profile picture updated successfully.';
}

$currentUser = ForumAuth::requireLogin($pdo, 'forum_login.php');
$headerAvatarUrl = ForumMediaPaths::forumHeaderAvatarUrl($currentUser);
$avatarUrl = '../../media/images/Form/defaltProfile.png';
if (!empty($currentUser['avatar_path'])) {
	$avatarUrl = ForumMediaPaths::forumPagePathFromStored((string) $currentUser['avatar_path']);
}

include __DIR__ . '/forum_profile_view.php';

function getOrCreateProfileCsrfToken(): string
{
	$token = $_SESSION['forum_profile_csrf'] ?? null;
	if (!is_string($token) || $token === '') {
		$token = bin2hex(random_bytes(32));
		$_SESSION['forum_profile_csrf'] = $token;
	}

	return $token;
}

function handleAvatarUpload(?array $avatarFile, int $userId, array &$errors): ?string
{
	if (!is_array($avatarFile) || !isset($avatarFile['error'])) {
		$errors[] = 'Please select an image to upload.';
		return null;
	}

	if ((int) $avatarFile['error'] !== UPLOAD_ERR_OK) {
		$errors[] = 'Upload failed. Please try again.';
		return null;
	}

	$maxSize = 5 * 1024 * 1024;
	if ((int) ($avatarFile['size'] ?? 0) > $maxSize) {
		$errors[] = 'Profile image is too large. Maximum size is 5MB.';
		return null;
	}

	$tmpPath = (string) ($avatarFile['tmp_name'] ?? '');
	$finfo = new finfo(FILEINFO_MIME_TYPE);
	$mimeType = (string) $finfo->file($tmpPath);
	$allowedTypes = [
		'image/jpeg' => 'jpg',
		'image/png' => 'png',
		'image/gif' => 'gif',
		'image/webp' => 'webp',
	];

	if (!isset($allowedTypes[$mimeType])) {
		$errors[] = 'Invalid image format. Allowed: JPG, PNG, GIF, WEBP.';
		return null;
	}

	ForumMediaPaths::ensureDirectories();
	$fileName = $userId . '_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $allowedTypes[$mimeType];
	$storedPath = ForumMediaPaths::storedPath(ForumMediaPaths::TYPE_AVATAR, $fileName);
	$targetPath = ForumMediaPaths::absoluteDir(ForumMediaPaths::TYPE_AVATAR) . DIRECTORY_SEPARATOR . $fileName;

	if (!move_uploaded_file($tmpPath, $targetPath)) {
		$errors[] = 'Could not save profile image. Please try again.';
		return null;
	}

	return $storedPath;
}

function upsertProfileAvatar(PDO $pdo, int $userId, string $username, string $avatarStoredPath): void
{
	$stmt = $pdo->prepare(
		'INSERT INTO profiles (user_id, display_name, bio, avatar_path, banner_path, theme_json)
		 VALUES (:user_id, :display_name, NULL, :avatar_path, NULL, NULL)
		 ON CONFLICT(user_id) DO UPDATE SET
			avatar_path = excluded.avatar_path,
			updated_at = datetime(\'now\')'
	);

	$stmt->execute([
		':user_id' => $userId,
		':display_name' => $username,
		':avatar_path' => $avatarStoredPath,
	]);
}


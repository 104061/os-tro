<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

/** @var PDO $pdo */
$currentUser = require_login($pdo);

$pageTitle = 'Edit Profile';
$errors = [];
$notice = '';

$stmt = $pdo->prepare('SELECT * FROM profiles WHERE user_id = :user_id');
$stmt->execute([':user_id' => $currentUser['id']]);
$profile = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $displayName = trim($_POST['display_name'] ?? '');
    $bio = trim($_POST['bio'] ?? '');

    try {
        $avatarInfo = save_uploaded_image($_FILES['avatar'] ?? ['error' => UPLOAD_ERR_NO_FILE], 'avatars', (int) $currentUser['id']);
        $bannerInfo = save_uploaded_image($_FILES['banner'] ?? ['error' => UPLOAD_ERR_NO_FILE], 'banners', (int) $currentUser['id']);

        $stmt = $pdo->prepare(
            'INSERT INTO profiles (user_id, display_name, bio, avatar_path, banner_path, theme_json)
             VALUES (:user_id, :display_name, :bio, :avatar_path, :banner_path, NULL)
             ON CONFLICT(user_id) DO UPDATE SET
                display_name = excluded.display_name,
                bio = excluded.bio,
                avatar_path = COALESCE(excluded.avatar_path, profiles.avatar_path),
                banner_path = COALESCE(excluded.banner_path, profiles.banner_path),
                updated_at = datetime("now")'
        );
        $stmt->execute([
            ':user_id' => $currentUser['id'],
            ':display_name' => $displayName !== '' ? $displayName : null,
            ':bio' => $bio !== '' ? $bio : null,
            ':avatar_path' => $avatarInfo['path'] ?? null,
            ':banner_path' => $bannerInfo['path'] ?? null,
        ]);

        $notice = 'Profile updated.';
        $stmt = $pdo->prepare('SELECT * FROM profiles WHERE user_id = :user_id');
        $stmt->execute([':user_id' => $currentUser['id']]);
        $profile = $stmt->fetch();
    } catch (RuntimeException $e) {
        $errors[] = $e->getMessage();
    }
}

$defaultAvatar = asset_url('media/images/forum/defaltProfile.png');
$avatarUrl = $profile && $profile['avatar_path'] ? asset_url($profile['avatar_path']) : $defaultAvatar;
$bannerUrl = $profile && $profile['banner_path'] ? asset_url($profile['banner_path']) : null;

include __DIR__ . '/_layout_top.php';
?>

<div class="card">
    <h2>Edit profile</h2>
    <?php if ($notice): ?>
        <div class="notice"><?php echo h($notice); ?></div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="error-list">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo h($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card">
        <strong>Current avatar</strong><br>
        <img src="<?php echo h($avatarUrl); ?>" alt="Avatar" style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px;">
        <?php if ($bannerUrl): ?>
            <div style="margin-top: 10px;">
                <strong>Current banner</strong><br>
                <img src="<?php echo h($bannerUrl); ?>" alt="Banner" style="width: 100%; max-width: 520px; height: 140px; object-fit: cover; border-radius: 8px;">
            </div>
        <?php endif; ?>
    </div>

    <form method="post" enctype="multipart/form-data">
        <div class="form-row">
            <label for="display_name">Display name</label>
            <input id="display_name" name="display_name" type="text" value="<?php echo h($profile['display_name'] ?? ''); ?>">
        </div>
        <div class="form-row">
            <label for="bio">Bio</label>
            <textarea id="bio" name="bio" rows="4"><?php echo h($profile['bio'] ?? ''); ?></textarea>
        </div>
        <div class="form-row">
            <label for="avatar">Avatar image</label>
            <input id="avatar" name="avatar" type="file" accept="image/*">
        </div>
        <div class="form-row">
            <label for="banner">Banner image</label>
            <input id="banner" name="banner" type="file" accept="image/*">
        </div>
        <button class="button" type="submit">Save profile</button>
    </form>
</div>

<?php include __DIR__ . '/_layout_bottom.php'; ?>

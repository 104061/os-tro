<?php
/** @var array<string, mixed> $profile */
/** @var array<int, array<string, mixed>> $popularPosts */
/** @var array<int, array<string, mixed>> $recentPosts */
/** @var array<int, array<string, mixed>> $availablePinPosts */
/** @var bool $isOwnProfile */
/** @var string $uploadNotice */
/** @var string $uploadError */
/** @var string $profileUrl */
/** @var string $headerAvatarUrl */
/** @var string $csrfToken */

require_once __DIR__ . '/../../lib/ForumCsrf.php';

$csrfToken = $csrfToken ?? ForumCsrf::token('profile');
$csrfField = '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') . '">';

$accentColor = (string) ($profile['accent'] ?? '#4f8dff');
$accentDark = (string) ($profile['accent_dark'] ?? '#4378d9');
$profileBio = (string) ($profile['bio'] ?? '');
$pinnedPost = is_array($profile['pinned_post'] ?? null) ? $profile['pinned_post'] : null;
$pinnedPostId = (int) ($profile['pinned_post_id'] ?? 0);

$pColors = array_map('strval', (array) ($profile['colors'] ?? []));
$colorDefaults = [
    'body_bg'     => '#daeaf8',
    'bg_start'    => '#daeaf8',
    'bg_end'      => '#c1d8f0',
    'card_bg'     => '#ffffff',
    'text_color'  => '#1d2f52',
    'muted_color' => '#5f759b',
    'sidebar_bg'  => '#f0f5ff',
];
$hasCustomColors = array_filter($pColors) !== [];

function pColorVal(array $pColors, array $defaults, string $key): string {
    return ($pColors[$key] !== '') ? $pColors[$key] : $defaults[$key];
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Os-Tro Archive - Profile</title>
    <link rel="stylesheet" href="../css/forum/forum.css">
    <link rel="stylesheet" href="../css/forum/forum_profile.css">

    <!--    do not touch this script at all i will be adding php if statements to it-->
    <!--    to check if they have a existing account or not to go to the correct page -->
    <!--    added this to make sure your ai does not touch my script at all, also do not touch -->
    <!--    account creation at all, this includes the view or any css scripts to it-->
    <script src="../javascript/forum_account_creation.js" defer></script>
    <script src="../javascript/forum_settings.js" defer></script>
    <script src="../javascript/forum_profile_editor.js" defer></script>
    <?php if ($hasCustomColors): ?>
    <style>
        body {
            background-color: <?= htmlspecialchars($pColors['body_bg'] ?: $colorDefaults['body_bg'], ENT_QUOTES, 'UTF-8') ?> !important;
            background-image: linear-gradient(160deg,
                <?= htmlspecialchars($pColors['bg_start'] ?: $colorDefaults['bg_start'], ENT_QUOTES, 'UTF-8') ?>,
                <?= htmlspecialchars($pColors['bg_end']   ?: $colorDefaults['bg_end'],   ENT_QUOTES, 'UTF-8') ?>
            ) !important;
        }
        <?php if (!empty($pColors['sidebar_bg'])): ?>
        .sidebar-nav { background: <?= htmlspecialchars($pColors['sidebar_bg'], ENT_QUOTES, 'UTF-8') ?> !important; }
        <?php endif; ?>
    </style>
    <?php endif; ?>
</head>
<body data-theme="<?= htmlspecialchars($currentTheme, ENT_QUOTES, 'UTF-8') ?>">

<div class="window">
    <div class="window-header">
        <div class="globe-wrap">
            <svg class="globe-svg" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"
            >
                <defs>
                    <radialGradient id="gBg" cx="38%" cy="32%" r="65%">
                        <stop offset="0%" stop-color="#70d2f8"/>
                        <stop offset="100%" stop-color="#1260c4"/>
                    </radialGradient>
                </defs>
                <circle cx="32" cy="32" r="30" fill="url(#gBg)" stroke="rgba(255,255,255,0.55)" stroke-width="1.5"/>
                <ellipse cx="32" cy="32" rx="30" ry="10" fill="none" stroke="rgba(255,255,255,0.28)" stroke-width="1"/>
                <ellipse cx="32" cy="32" rx="30" ry="20" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="1"/>
                <ellipse cx="32" cy="32" rx="13" ry="30" fill="none" stroke="rgba(255,255,255,0.25)" stroke-width="1"/>
                <line x1="32" y1="2" x2="32" y2="62" stroke="rgba(255,255,255,0.25)" stroke-width="1"/>
                <path d="M18 19 Q24 13 33 17 L35 26 Q27 30 18 25 Z" fill="#3dbe52" opacity="0.9"/>
                <path d="M30 28 Q38 22 47 27 L48 37 Q39 42 30 36 Z" fill="#3dbe52" opacity="0.9"/>
                <path d="M12 31 Q17 27 22 31 L22 39 Q16 41 12 37 Z" fill="#3dbe52" opacity="0.9"/>
                <path d="M35 41 Q39 39 43 41 L42 46 Q38 47 35 44 Z" fill="#3dbe52" opacity="0.9"/>
                <ellipse cx="22" cy="20" rx="7" ry="5" fill="rgba(255,255,255,0.2)" transform="rotate(-20 22 20)"/>
            </svg>
        </div>

        <div class="header-text">
            <h1>Os-Tro Archive</h1>
            <p>the one stop shop for all your os needs</p>
        </div>

        <div class="header-right">
            <div class="theme-dropdown">
                <button class="theme-btn" id="themeBtn" hidden>🎨 Theme ▾</button>
                <div class="theme-menu" id="themeMenu">
                    <button class="theme-option">🌿 Frutiger Aero</button>
                    <button class="theme-option">🌳 Frutiger Eco</button>
                    <button class="theme-option">🌊 Frutiger Aqua</button>
                    <button class="theme-option">🎶 Hatsune Miku</button>
                    <button class="theme-option">🥖 Kasane Teto</button>
                    <button class="theme-option">🤳 Akita Neru</button>
                    <button class="theme-option">☭ Communism</button>
                </div>
            </div>

            <div
                class="profile-pic"
                title="Profile Picture"
                data-profile-url="<?= htmlspecialchars($profileUrl, ENT_QUOTES, 'UTF-8') ?>"
                data-avatar-url="<?= htmlspecialchars($headerAvatarUrl, ENT_QUOTES, 'UTF-8') ?>"
            ></div>
        </div>
    </div>

    <div class="window-body">
        <nav class="sidebar-nav">
            <a class="nav-btn" href="forum_homepage.php">🏠 Home</a>
            <a class="nav-btn" href="forum_posts.php">📋 Posts</a>
            <a class="nav-btn" href="forum_post_create.php">✍️ Create Post</a>
            <a class="nav-btn" href="forum_search.php">🔍 Browse</a>
            <a class="nav-btn" href="forum_settings.php">⚙️ Settings</a>
        </nav>

        <main class="posts-panel profile-page-panel">
            <div class="posts-banner">POSTS</div>

            <?php if ($uploadNotice !== ''): ?>
                <div style="margin: 12px 0 0; padding: 10px 12px; border-radius: 10px; background: rgba(185, 238, 198, 0.72); border: 1px solid rgba(72, 160, 92, 0.45); color: #1b5a29; font-size: 14px;">
                    <?= htmlspecialchars($uploadNotice, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if ($uploadError !== ''): ?>
                <div style="margin: 12px 0 0; padding: 10px 12px; border-radius: 10px; background: rgba(255, 225, 225, 0.82); border: 1px solid rgba(210, 90, 90, 0.55); color: #7c1f1f; font-size: 14px;">
                    <?= htmlspecialchars($uploadError, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if ($isOwnProfile): ?>
                <form id="profileImageUploadForm" method="post" enctype="multipart/form-data" style="display:none;">
                    <?= $csrfField ?>
                    <input type="hidden" name="profile_upload_target" id="profileUploadTargetInput" value="">
                    <input type="file" name="profile_image" id="profileImageInput" accept="image/jpeg,image/png,image/gif,image/webp">
                </form>
            <?php endif; ?>

            <div class="profile-shell" style="
                --profile-accent: <?= htmlspecialchars($accentColor, ENT_QUOTES, 'UTF-8') ?>;
                --profile-accent-dark: <?= htmlspecialchars($accentDark, ENT_QUOTES, 'UTF-8') ?>;
                <?php if (!empty($pColors['card_bg'])): ?>--profile-card-bg: <?= htmlspecialchars($pColors['card_bg'], ENT_QUOTES, 'UTF-8') ?>;<?php endif; ?>
                <?php if (!empty($pColors['text_color'])): ?>--profile-text: <?= htmlspecialchars($pColors['text_color'], ENT_QUOTES, 'UTF-8') ?>;<?php endif; ?>
                <?php if (!empty($pColors['muted_color'])): ?>--profile-muted: <?= htmlspecialchars($pColors['muted_color'], ENT_QUOTES, 'UTF-8') ?>;<?php endif; ?>
            ">                <?php if ($isOwnProfile): ?>
                    <div class="profile-mode-bar">
                        <button type="button" class="profile-mode-toggle" id="profileModeToggle" aria-pressed="false">
                            <span class="profile-mode-toggle-icon">✏️</span>
                            <span class="profile-mode-toggle-label">Edit Profile</span>
                        </button>
                    </div>
                <div class="profile-colors-panel">
                    <form class="profile-colors-form" method="post">
                        <?= $csrfField ?>
                        <input type="hidden" name="profile_update_field" value="colors">
                        <div class="profile-colors-grid">
                            <label class="profile-color-row">
                                <span>Page background</span>
                                <input type="color" name="body_bg" value="<?= htmlspecialchars(pColorVal($pColors, $colorDefaults, 'body_bg'), ENT_QUOTES, 'UTF-8') ?>">
                            </label>
                            <label class="profile-color-row">
                                <span>Gradient start</span>
                                <input type="color" name="bg_start" value="<?= htmlspecialchars(pColorVal($pColors, $colorDefaults, 'bg_start'), ENT_QUOTES, 'UTF-8') ?>">
                            </label>
                            <label class="profile-color-row">
                                <span>Gradient end</span>
                                <input type="color" name="bg_end" value="<?= htmlspecialchars(pColorVal($pColors, $colorDefaults, 'bg_end'), ENT_QUOTES, 'UTF-8') ?>">
                            </label>
                            <label class="profile-color-row">
                                <span>Card background</span>
                                <input type="color" name="card_bg" value="<?= htmlspecialchars(pColorVal($pColors, $colorDefaults, 'card_bg'), ENT_QUOTES, 'UTF-8') ?>">
                            </label>
                            <label class="profile-color-row">
                                <span>Text colour</span>
                                <input type="color" name="text_color" value="<?= htmlspecialchars(pColorVal($pColors, $colorDefaults, 'text_color'), ENT_QUOTES, 'UTF-8') ?>">
                            </label>
                            <label class="profile-color-row">
                                <span>Muted text</span>
                                <input type="color" name="muted_color" value="<?= htmlspecialchars(pColorVal($pColors, $colorDefaults, 'muted_color'), ENT_QUOTES, 'UTF-8') ?>">
                            </label>
                            <label class="profile-color-row">
                                <span>Sidebar background</span>
                                <input type="color" name="sidebar_bg" value="<?= htmlspecialchars(pColorVal($pColors, $colorDefaults, 'sidebar_bg'), ENT_QUOTES, 'UTF-8') ?>">
                            </label>
                        </div>
                        <div class="profile-colors-actions">
                            <button type="submit" class="profile-colors-save">💾 Save colours</button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
                <section class="profile-top-card">
                    <div class="profile-hero">
                        <div class="profile-banner-area<?= $isOwnProfile ? ' is-clickable-profile-media' : '' ?>"<?= $isOwnProfile ? ' data-profile-upload-target="banner" title="Click to change banner" style="cursor:pointer;"' : '' ?>>
                            <?php if (!empty($profile['banner_url'])): ?>
                                <img
                                    class="profile-banner-image"
                                    src="<?= htmlspecialchars((string) $profile['banner_url'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="Profile banner">
                            <?php else: ?>
                                <div class="profile-banner-placeholder"></div>
                            <?php endif; ?>
                        </div>

                        <div class="profile-user-block">
                            <?php if ($isOwnProfile): ?>
                                <form class="profile-accent-form" method="post">
                                    <?= $csrfField ?>
                                    <input type="hidden" name="profile_update_field" value="accent">
                                    <label class="profile-accent-picker" title="Choose accent colour">
                                        <span class="profile-visually-hidden">Choose accent colour</span>
                                        <input type="color" name="accent_value" value="<?= htmlspecialchars($accentColor, ENT_QUOTES, 'UTF-8') ?>" onchange="this.form.submit()">
                                    </label>
                                </form>
                            <?php endif; ?>

                            <div class="profile-avatar-large<?= $isOwnProfile ? ' is-clickable-profile-media' : '' ?>"<?= $isOwnProfile ? ' data-profile-upload-target="avatar" title="Click to change avatar" style="cursor:pointer;"' : '' ?>>
                                <?php if (!empty($profile['avatar_url'])): ?>
                                    <img
                                        src="<?= htmlspecialchars((string) $profile['avatar_url'], ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars((string) ($profile['username'] ?? 'username'), ENT_QUOTES, 'UTF-8') ?> avatar">
                                <?php else: ?>
                                    <div class="profile-avatar-fallback-head"></div>
                                    <div class="profile-avatar-fallback-shoulders"></div>
                                <?php endif; ?>
                            </div>

                            <div class="profile-username-box">
                                <?= htmlspecialchars((string) ($profile['username'] ?? 'username'), ENT_QUOTES, 'UTF-8') ?>
                            </div>

                            <div class="profile-user-meta">
                                <span><?= (int) ($profile['posts_count'] ?? 0) ?> posts</span>
                                <span class="profile-user-meta-sep">·</span>
                                <span><?= (int) ($profile['likes_count'] ?? 0) ?> likes</span>
                            </div>

                            <div class="profile-user-since">
                                <?= htmlspecialchars((string) ($profile['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                            </div>

                            <?php if ($isOwnProfile): ?>
                                <?php if ($profileBio !== ''): ?>
                                    <p class="profile-user-tagline profile-user-bio-view">
                                        <?= nl2br(htmlspecialchars($profileBio, ENT_QUOTES, 'UTF-8')) ?>
                                    </p>
                                <?php else: ?>
                                    <p class="profile-user-tagline profile-user-bio-view profile-user-bio-view--empty">Add a bio in edit mode…</p>
                                <?php endif; ?>
                                <form class="profile-bio-form" method="post">
                                    <?= $csrfField ?>
                                    <input type="hidden" name="profile_update_field" value="bio">
                                    <textarea class="profile-bio-textarea" name="bio_value" maxlength="160" rows="3" placeholder="Add a short bio or tagline..."><?= htmlspecialchars($profileBio, ENT_QUOTES, 'UTF-8') ?></textarea>
                                    <div class="profile-bio-actions">
                                        <span class="profile-bio-count"><?= mb_strlen($profileBio) ?>/160</span>
                                        <button type="submit" class="profile-bio-save">Save</button>
                                    </div>
                                </form>
                            <?php elseif ($profileBio !== ''): ?>
                                <p class="profile-user-tagline">
                                    <?= nl2br(htmlspecialchars($profileBio, ENT_QUOTES, 'UTF-8')) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <section class="profile-post-groups">
                        <?php if ($pinnedPost !== null): ?>
                            <div class="profile-post-group profile-post-group--pinned">
                                <div class="profile-group-label">Pinned</div>
                                <div class="profile-post-group-main">
                                    <a class="profile-pinned-card" href="forum_detail.php?id=<?= urlencode((string) ($pinnedPost['id'] ?? '')) ?>">
                                        <div class="profile-pinned-card-copy">
                                            <div class="profile-pinned-card-kicker">
                                                <span class="profile-pinned-card-pin">📌</span>
                                                <span>Pinned post</span>
                                            </div>
                                            <h2 class="profile-pinned-card-title"><?= htmlspecialchars((string) ($pinnedPost['title'] ?? 'Untitled post'), ENT_QUOTES, 'UTF-8') ?></h2>
                                        </div>
                                        <div class="profile-pinned-card-media" style="background-image: url('<?= htmlspecialchars(forumProfileCardImage($pinnedPost['image_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>');"></div>
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="profile-post-group">
                            <div class="profile-group-label">Most popular</div>

                            <div class="profile-post-group-main">
                                <div class="profile-card-grid">
                                    <?php if (empty($popularPosts)): ?>
                                        <p class="profile-no-posts">No posts yet.</p>
                                    <?php else: ?>
                                        <?php foreach (array_slice($popularPosts, 0, 3) as $post): ?>
                                            <a class="profile-mini-card profile-mini-card-link" href="forum_detail.php?id=<?= urlencode((string) ($post['id'] ?? '')) ?>">
                                                <div class="profile-mini-card-top">
                                                    <div class="profile-mini-card-avatar">
                                                        <?php if (!empty($post['avatar_url'])): ?>
                                                            <img src="<?= htmlspecialchars((string) $post['avatar_url'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="profile-mini-card-title-text">
                                                        <?= htmlspecialchars((string) ($post['title'] ?? 'Untitled post'), ENT_QUOTES, 'UTF-8') ?>
                                                    </div>
                                                </div>
                                                <div
                                                    class="profile-mini-card-body profile-mini-card-cover"
                                                    style="background-image: url('<?= htmlspecialchars(forumProfileCardImage($post['image_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>');"
                                                ></div>
                                                <div class="profile-mini-card-foot">
                                                    <?= htmlspecialchars((string) ($post['tag'] ?? 'Post'), ENT_QUOTES, 'UTF-8') ?>
                                                </div>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>

                                <?php if ($isOwnProfile): ?>
                                    <form class="profile-pin-post-form" method="post">
                                        <?= $csrfField ?>
                                        <input type="hidden" name="profile_update_field" value="pinned_post">
                                        <label class="profile-pin-post-label" for="profilePinnedPostSelect">Pin a post</label>
                                        <div class="profile-pin-post-controls">
                                            <select id="profilePinnedPostSelect" name="post_id"<?= empty($availablePinPosts) ? ' disabled' : '' ?>>
                                                <option value="0">No pinned post</option>
                                                <?php foreach ($availablePinPosts as $postOption): ?>
                                                    <option value="<?= (int) ($postOption['id'] ?? 0) ?>"<?= $pinnedPostId === (int) ($postOption['id'] ?? 0) ? ' selected' : '' ?>>
                                                        <?= htmlspecialchars((string) ($postOption['title'] ?? 'Untitled post'), ENT_QUOTES, 'UTF-8') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit"<?= empty($availablePinPosts) ? ' disabled' : '' ?>>Save</button>
                                        </div>
                                        <?php if (empty($availablePinPosts)): ?>
                                            <p class="profile-pin-post-empty">Create a post first to pin it here.</p>
                                        <?php endif; ?>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </section>
                </section>
            </div>
        </main>
    </div>
</div>

<div class="profile-image-editor" id="profileImageEditor" aria-hidden="true">
    <div class="profile-image-editor-dialog" role="dialog" aria-modal="true" aria-labelledby="profileImageEditorTitle">
        <div class="profile-image-editor-header">
            <h2 id="profileImageEditorTitle">Adjust image</h2>
            <button type="button" class="profile-image-editor-close" id="profileImageEditorClose" aria-label="Close editor">×</button>
        </div>
        <div class="profile-image-editor-body">
            <p class="profile-image-editor-hint" id="profileImageEditorHint"></p>
            <div class="profile-image-editor-stage-shell">
                <div class="profile-image-editor-stage" id="profileImageEditorStage">
                    <img id="profileImageEditorImage" alt="">
                </div>
            </div>
            <label class="profile-image-editor-zoom">
                Zoom
                <input type="range" id="profileImageEditorZoom" min="1" max="3" step="0.01" value="1">
            </label>
        </div>
        <div class="profile-image-editor-actions">
            <button type="button" class="profile-image-editor-cancel" id="profileImageEditorCancel">Cancel</button>
            <button type="button" class="profile-image-editor-save" id="profileImageEditorSave">Save</button>
        </div>
    </div>
</div>

<script>
    function toggleThemeMenu(e) {
        e.stopPropagation();
        document.getElementById('themeMenu').classList.toggle('open');
    }

    function setTheme(t) {
        document.body.setAttribute('data-theme', t);
        document.getElementById('themeMenu').classList.remove('open');
    }

    document.addEventListener('click', function () {
        document.getElementById('themeMenu').classList.remove('open');
    });

</script>

</body>
</html>

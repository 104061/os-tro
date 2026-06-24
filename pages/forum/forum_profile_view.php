<?php
/** @var array<string, mixed> $profile */
/** @var array<int, array<string, mixed>> $popularPosts */
/** @var array<int, array<string, mixed>> $recentPosts */
/** @var bool $isOwnProfile */
/** @var string $uploadNotice */
/** @var string $uploadError */
/** @var string $profileUrl */
/** @var string $headerAvatarUrl */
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

    <!--    do not touch this script at all i will be adding php if statements to it-->
    <!--    to check if they have a existing account or not to go to the correct page -->
    <!--    added this to make sure your ai does not touch my script at all, also do not touch -->
    <!--    account creation at all, this includes the view or any css scripts to it-->
    <script src="../javascript/forum_account_creation.js" defer></script>
</head>
<body data-theme="blue">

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
                <button class="theme-btn" id="themeBtn" onclick="toggleThemeMenu(event)" hidden>🎨 Theme ▾</button>
                <div class="theme-menu" id="themeMenu">
                    <button class="theme-option" onclick="setTheme('aero')">🌿 Frutiger Aero</button>
                    <button class="theme-option" onclick="setTheme('eco')">🌳 Frutiger Eco</button>
                    <button class="theme-option" onclick="setTheme('aqua')">🌊 Frutiger Aqua</button>
                    <button class="theme-option" onclick="setTheme('miku')">🎶 Hatsune Miku</button>
                    <button class="theme-option" onclick="setTheme('teto')">🥖 Kasane Teto</button>
                    <button class="theme-option" onclick="setTheme('neru')">🤳 Akita Neru</button>
                    <button class="theme-option" onclick="setTheme('ussr')">☭ Communism</button>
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
            <button class="nav-btn">🔍 Browse</button>
            <button class="nav-btn">👥 Members</button>
            <button class="nav-btn">📢 News</button>
            <button class="nav-btn">⚙️ Settings</button>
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
                    <input type="hidden" name="profile_upload_target" id="profileUploadTargetInput" value="">
                    <input type="file" name="profile_image" id="profileImageInput" accept="image/jpeg,image/png,image/gif,image/webp">
                </form>
            <?php endif; ?>

            <div class="profile-shell">
                <section class="profile-top-card">
                    <div class="profile-hero">
                        <div class="profile-user-block">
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
                        </div>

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
                    </div>

                    <div class="profile-stats-bar">
                        <div class="profile-stat">
                            <span class="profile-stat-label">Posts</span>
                            <span class="profile-stat-value"><?= (int) ($profile['posts_count'] ?? 0) ?></span>
                        </div>

                        <div class="profile-stat">
                            <span class="profile-stat-label">Likes</span>
                            <span class="profile-stat-value"><?= (int) ($profile['likes_count'] ?? 0) ?></span>
                        </div>
                    </div>

                    <section class="profile-post-groups">
                        <div class="profile-post-group">
                            <div class="profile-group-label">Most popular</div>

                            <div class="profile-card-grid">
                                <?php if (empty($popularPosts)): ?>
                                    <?php for ($i = 0; $i < 3; $i++): ?>
                                        <article class="profile-mini-card">
                                            <div class="profile-mini-card-top">
                                                <div class="profile-mini-card-avatar"></div>
                                                <div class="profile-mini-card-title"></div>
                                            </div>
                                            <div class="profile-mini-card-body"></div>
                                            <div class="profile-mini-card-foot"></div>
                                        </article>
                                    <?php endfor; ?>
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
                        </div>

                        <div class="profile-post-group">
                            <div class="profile-group-label">Most recent</div>

                            <div class="profile-card-grid">
                                <?php if (empty($recentPosts)): ?>
                                    <?php for ($i = 0; $i < 3; $i++): ?>
                                        <article class="profile-mini-card">
                                            <div class="profile-mini-card-top">
                                                <div class="profile-mini-card-avatar"></div>
                                                <div class="profile-mini-card-title"></div>
                                            </div>
                                            <div class="profile-mini-card-body"></div>
                                            <div class="profile-mini-card-foot"></div>
                                        </article>
                                    <?php endfor; ?>
                                <?php else: ?>
                                    <?php foreach (array_slice($recentPosts, 0, 3) as $post): ?>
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
                        </div>
                    </section>
                </section>
            </div>
        </main>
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

    document.addEventListener('DOMContentLoaded', function () {
        const uploadForm = document.getElementById('profileImageUploadForm');
        const uploadTargetInput = document.getElementById('profileUploadTargetInput');
        const uploadInput = document.getElementById('profileImageInput');

        if (uploadForm && uploadTargetInput && uploadInput) {
            document.querySelectorAll('[data-profile-upload-target]').forEach(function (element) {
                element.addEventListener('click', function () {
                    uploadTargetInput.value = element.getAttribute('data-profile-upload-target') || '';
                    uploadInput.click();
                });
            });

            uploadInput.addEventListener('change', function () {
                if (!uploadInput.files || uploadInput.files.length === 0) {
                    return;
                }
                uploadForm.submit();
            });
        }
    });
</script>

</body>
</html>

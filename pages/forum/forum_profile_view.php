<?php
/** @var array<string, mixed> $currentUser */
/** @var string $profileUrl */
/** @var string $notice */
/** @var array<int, string> $errors */
/** @var string $csrfToken */
/** @var string $avatarUrl */
/** @var string $headerAvatarUrl */
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Os-Tro Archive – Profile</title>
    <link rel="stylesheet" href="../css/forum/forum.css">
    <script src="../javascript/forum_account_creation.js" defer></script>
</head>
<body data-theme="blue">

<div class="window">
    <div class="window-header">
        <div class="globe-wrap">
            <svg class="globe-svg" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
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
            <p>profile placeholder</p>
        </div>

        <div class="header-right">
            <div class="theme-dropdown">
                <button class="theme-btn" id="themeBtn" onclick="toggleThemeMenu(event)">🎨 Theme ▾</button>
                <div class="theme-menu" id="themeMenu">
                    <button class="theme-option" onclick="setTheme('aero')">
                        🌿 Frutiger Aero
                    </button>
                    <button class="theme-option" onclick="setTheme('eco')">
                        🌳 Frutiger Eco
                    </button>
                    <button class="theme-option" onclick="setTheme('aqua')">
                        🌊 Frutiger Aqua
                    </button>
                    <button class="theme-option" onclick="setTheme('miku')">
                        🎶 Hatsune Miku
                    </button>
                    <button class="theme-option" onclick="setTheme('teto')">
                        🥖 Kasane Teto
                    </button>
                    <button class="theme-option" onclick="setTheme('neru')">
                        🤳 Akita Neru
                    </button>
                    <button class="theme-option" onclick="setTheme('ussr')">
                        ☭ Communism
                    </button>
                </div>
            </div>
            <div class="profile-pic" title="Profile Picture" data-profile-url="<?= htmlspecialchars($profileUrl, ENT_QUOTES, 'UTF-8') ?>" data-avatar-url="<?= htmlspecialchars($headerAvatarUrl ?? '../../media/images/Form/defaltProfile.png', ENT_QUOTES, 'UTF-8') ?>"></div>
        </div>
    </div>

    <div class="window-body">
        <nav class="sidebar-nav">
            <a class="nav-btn" href="forum_homepage.php">🏠 Home</a>
            <a class="nav-btn" href="forum_posts.php">📋 Posts</a>
            <a class="nav-btn" href="forum_post_create.php">✍️ Create Post</a>
            <a class="nav-btn" href="forum_search.php">🔍 Browse</a>
            <button class="nav-btn">👥 Members</button>
            <button class="nav-btn">📢 News</button>
            <button class="nav-btn">⚙️ Settings</button>
        </nav>

        <div class="posts-panel">
            <div class="main-creation">
                <div class="account-holder account-holder--narrow">
                    <div class="account-card">
                        <div class="account-card-header">
                            <p class="account-eyebrow">Profile</p>
                            <h2>@<?= htmlspecialchars((string) $currentUser['username'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <p class="account-description">Placeholder profile page for redirect testing.</p>
                        </div>

                        <div class="account-credentials">
                            <div class="account-notice" role="status">
                                <?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?>
                            </div>

                            <?php if (!empty($errors)): ?>
                                <div class="error-box" style="margin-bottom: 12px;">
                                    <ul>
                                        <?php foreach ($errors as $error): ?>
                                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <div class="form-row" style="text-align:center;">
                                <label>Current profile picture</label>
                                <img
                                    src="<?= htmlspecialchars($avatarUrl, ENT_QUOTES, 'UTF-8') ?>"
                                    alt="Profile picture"
                                    style="width:112px;height:112px;border-radius:50%;object-fit:cover;border:2px solid rgba(0,0,0,0.15);display:block;margin:8px auto 0;"
                                >
                            </div>

                            <form method="post" enctype="multipart/form-data">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="upload_avatar" value="1">

                                <div class="form-row">
                                    <label for="avatar">Upload new profile picture</label>
                                    <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/gif,image/webp" required>
                                    <small class="helper-text">Allowed: JPG, PNG, GIF, WEBP. Max 5MB.</small>
                                </div>

                                <div class="action-row" style="margin-top: 10px;">
                                    <button class="submit-button" type="submit">Save profile picture</button>
                                </div>
                            </form>

                            <div class="form-row">
                                <label for="profile_username">Username</label>
                                <input id="profile_username" type="text" value="<?= htmlspecialchars((string) $currentUser['username'], ENT_QUOTES, 'UTF-8') ?>" readonly>
                            </div>

                            <div class="form-row">
                                <label for="profile_email">Email</label>
                                <input id="profile_email" type="text" value="<?= htmlspecialchars((string) $currentUser['email'], ENT_QUOTES, 'UTF-8') ?>" readonly>
                            </div>

                            <div class="form-row">
                                <label for="profile_display_name">Display name</label>
                                <input id="profile_display_name" type="text" value="<?= htmlspecialchars((string) ($currentUser['display_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" readonly>
                            </div>

                            <div class="account-links">
                                <a class="account-link account-link--button" href="forum_post_create.php">Create a post</a>
                                <a class="account-link" href="forum_logout.php">Sign out</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
    document.addEventListener('click', function() {
        document.getElementById('themeMenu').classList.remove('open');
    });
</script>

</body>
</html>


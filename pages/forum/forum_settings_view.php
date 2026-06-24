<?php
/** @var string $csrfToken */
/** @var array<int, string> $errors */
/** @var string $notice */
/** @var string $currentUsername */
/** @var string $currentTheme */
/** @var bool $reduceMotion */
/** @var bool $compactMode */
/** @var array<int, string> $allowedThemes */
/** @var string $headerAvatarUrl */

$themeLabels = [
        'aero' => '🌿 Frutiger Aero',
        'eco'  => '🌳 Frutiger Eco',
        'aqua' => '🌊 Frutiger Aqua',
        'miku' => '🎶 Hatsune Miku',
        'teto' => '🥖 Kasane Teto',
        'neru' => '🤳 Akita Neru',
        'ussr' => '☭ Communism',
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Os-Tro Archive - Settings</title>
    <link rel="stylesheet" href="../css/forum/forum.css">
    <link rel="stylesheet" href="../css/forum/forum_settings.css">
    <script src="../javascript/forum_settings.js" defer></script>
    <script src="../javascript/forum_account_creation.js" defer></script>
</head>
<body
        data-theme="<?= htmlspecialchars($currentTheme, ENT_QUOTES, 'UTF-8') ?>"
        data-reduce-motion="<?= $reduceMotion ? '1' : '0' ?>"
        data-compact="<?= $compactMode ? '1' : '0' ?>"
>
<div class="theme-transition-veil" id="themeTransitionVeil" aria-hidden="true"></div>

<div class="window">
    <div class="window-header">
        <div class="globe-wrap">
            <svg class="globe-svg" viewBox="0 0 64 64" xmlns="[w3.org](http://www.w3.org/2000/svg)">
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
                <button class="theme-btn" id="themeBtn" type="button" hidden>🎨 Theme ▾</button>
                <div class="theme-menu" id="themeMenu">
                    <?php foreach ($themeLabels as $value => $label): ?>
                        <button
                                class="theme-option<?= $currentTheme === $value ? ' active' : '' ?>"
                                type="button"
                                data-theme-value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                        </button>
                    <?php endforeach; ?>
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
            <a class="nav-btn active " href="forum_settings.php">⚙️ Settings</a>
        </nav>

        <div class="posts-panel settings-page-panel">
            <div class="posts-banner">SETTINGS</div>

            <div class="main-creation settings-main">
                <div class="account-holder settings-holder">
                    <?php if ($notice !== ''): ?>
                        <div class="account-notice settings-feedback" role="status">
                            <?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($errors !== []): ?>
                        <div class="account-error settings-feedback" role="alert">
                            <strong>Please fix the following:</strong>
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="settings-layout">
                        <nav class="settings-nav" aria-label="Settings sections">
                            <button class="settings-nav-btn active" type="button" data-settings-target="account">Account</button>
                            <button class="settings-nav-btn" type="button" data-settings-target="security">Security</button>
                            <button class="settings-nav-btn" type="button" data-settings-target="appearance">Appearance</button>
                            <button class="settings-nav-btn" type="button" data-settings-target="session">Session</button>
                        </nav>

                        <div class="settings-sections">
                            <section class="settings-section active" data-settings-section="account">
                                <div class="account-card settings-card">
                                    <div class="account-card-header settings-card-header">
                                        <p class="account-eyebrow">Account</p>
                                        <h2>Change username</h2>
                                        <p class="account-description">Update how your name appears around the forum.</p>
                                    </div>

                                    <form method="post" class="account-credentials settings-credentials">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="settings_action" value="username">

                                        <div class="form-row">
                                            <label for="username">Username</label>
                                            <input
                                                    id="username"
                                                    type="text"
                                                    name="username"
                                                    maxlength="32"
                                                    required
                                                    value="<?= htmlspecialchars($currentUsername, ENT_QUOTES, 'UTF-8') ?>"
                                            >
                                            <p class="form-help">3 to 32 characters. Letters, numbers, dots, underscores, and hyphens only.</p>
                                        </div>

                                        <div class="account-actions">
                                            <button type="submit" class="account-submit">Save username</button>
                                        </div>
                                    </form>
                                </div>
                            </section>

                            <section class="settings-section" data-settings-section="security">
                                <div class="account-card settings-card">
                                    <div class="account-card-header settings-card-header">
                                        <p class="account-eyebrow">Security</p>
                                        <h2>Change password</h2>
                                        <p class="account-description">Use a strong password with at least one letter and one number.</p>
                                    </div>

                                    <form method="post" class="account-credentials settings-credentials" id="passwordForm">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="settings_action" value="password">

                                        <div class="form-row">
                                            <label for="current_password">Current password</label>
                                            <input id="current_password" type="password" name="current_password" required>
                                        </div>

                                        <div class="form-row">
                                            <label for="new_password">New password</label>
                                            <input id="new_password" type="password" name="new_password" minlength="8" required>
                                        </div>

                                        <div class="form-row">
                                            <label for="confirm_password">Confirm new password</label>
                                            <input id="confirm_password" type="password" name="confirm_password" minlength="8" required>
                                            <p class="form-help" id="passwordMatchHelp"></p>
                                        </div>

                                        <div class="account-actions">
                                            <button type="submit" class="account-submit" id="passwordSubmit">Update password</button>
                                        </div>
                                    </form>
                                </div>
                            </section>

                            <section class="settings-section" data-settings-section="appearance">
                                <div class="account-card settings-card">
                                    <div class="account-card-header settings-card-header">
                                        <p class="account-eyebrow">Appearance</p>
                                        <h2>Theme and display</h2>
                                        <p class="account-description">Change your theme and a couple of small display preferences.</p>
                                    </div>

                                    <form method="post" class="account-credentials settings-credentials" id="preferencesForm">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="settings_action" value="preferences">

                                        <div class="form-row">
                                            <label for="theme">Theme</label>
                                            <select id="theme" name="theme">
                                                <?php foreach ($themeLabels as $value => $label): ?>
                                                    <option value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>" <?= $currentTheme === $value ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="settings-toggle-row">
                                            <label class="settings-toggle" for="reduce_motion">
                                                <input id="reduce_motion" type="checkbox" name="reduce_motion" value="1" <?= $reduceMotion ? 'checked' : '' ?>>
                                                <span class="settings-toggle-text">
                                                    <strong>Reduce motion</strong>
                                                    <span class="form-help">Turns off most transitions on this device.</span>
                                                </span>
                                            </label>
                                        </div>

                                        <div class="settings-toggle-row">
                                            <label class="settings-toggle" for="compact">
                                                <input id="compact" type="checkbox" name="compact" value="1" <?= $compactMode ? 'checked' : '' ?>>
                                                <span class="settings-toggle-text">
                                                    <strong>Compact mode</strong>
                                                    <span class="form-help">Uses slightly tighter spacing in settings.</span>
                                                </span>
                                            </label>
                                        </div>

                                        <div class="account-actions">
                                            <button type="submit" class="account-submit">Save preferences</button>
                                        </div>
                                    </form>
                                </div>
                            </section>

                            <section class="settings-section" data-settings-section="session">
                                <div class="account-card settings-card">
                                    <div class="account-card-header settings-card-header">
                                        <p class="account-eyebrow">Session</p>
                                        <h2>Log out</h2>
                                        <p class="account-description">End your current session and return to the login page.</p>
                                    </div>

                                    <form method="post" class="account-credentials settings-credentials">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="settings_action" value="logout">

                                        <div class="account-actions account-actions-left">
                                            <button type="submit" class="account-submit settings-logout-btn">Log out</button>
                                        </div>
                                    </form>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

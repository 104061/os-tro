<?php
/** @var string $csrfToken */
/** @var array<int, string> $errors */
/** @var string $notice */
/** @var array<string, string> $form */
/** @var array<string, mixed>|null $currentUser */
/** @var bool $isVerificationMode */
/** @var string $profileUrl */
/** @var string $headerAvatarUrl */

$errors = $errors ?? [];
$notice = $notice ?? '';
$form = $form ?? ['username' => '', 'email' => '', 'verification_code' => ''];
$currentUser = $currentUser ?? null;
$isVerificationMode = $isVerificationMode ?? false;
$profileUrl = $profileUrl ?? 'forum_account_creation.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Os-Tro Archive – Forum</title>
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
            <div class="profile-pic" title="Profile Picture" data-profile-url="<?= htmlspecialchars($profileUrl ?? 'forum_account_creation.php', ENT_QUOTES, 'UTF-8') ?>" data-avatar-url="<?= htmlspecialchars($headerAvatarUrl ?? '../../media/images/Form/defaltProfile.png', ENT_QUOTES, 'UTF-8') ?>"></div>
        </div>
    </div>

    <div class="window-body">
        <nav class="sidebar-nav">
            <a class="nav-btn " href="forum_homepage.php">🏠 Home</a>
            <a class="nav-btn" href="forum_posts.php">📋 Posts</a>
            <a class="nav-btn" href="forum_post_create.php">✍️ Create Post</a>
            <a class="nav-btn" href="forum_search.php">🔍 Browse</a>
            <button class="nav-btn">👥 Members</button>
            <button class="nav-btn">📢 News</button>
            <button class="nav-btn">⚙️ Settings</button>
        </nav>

        <div class="posts-panel">
            <div class="main-creation">
                <div class="account-holder">
                    <div class="account-card">
                        <div class="account-card-header">
                            <p class="account-eyebrow">Register</p>
                            <h2>Create a forum account</h2>
                            <p class="account-description">Create your account to post, upload media, and use the forum features.</p>
                        </div>

                        <form action="" method="post" class="account-credentials">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">

                            <?php if (!empty($notice)): ?>
                                <div class="account-notice" role="status">
                                    <?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($errors)): ?>
                                <div class="account-error" role="alert">
                                    <strong>Please fix the following:</strong>
                                    <ul>
                                        <?php foreach ($errors as $error): ?>
                                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <div class="user-display form-row">
                                <label for="username">Username</label>
                                <input id="username" type="text" name="username" placeholder="Username" maxlength="32" <?= !empty($isVerificationMode) ? 'readonly' : 'required' ?> value="<?= htmlspecialchars($form['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>" <?= $currentUser !== null ? 'disabled' : '' ?>>
                            </div>

                            <div class="user-mail form-row">
                                <label for="email">Email address</label>
                                <input id="email" type="email" name="email" placeholder="Email" maxlength="190" <?= !empty($isVerificationMode) ? 'readonly' : 'required' ?> value="<?= htmlspecialchars($form['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" <?= $currentUser !== null ? 'disabled' : '' ?>>
                            </div>

                            <div class="user-password form-row">
                                <label for="password">Password</label>
                                <input id="password" type="password" name="password" placeholder="<?= !empty($isVerificationMode) ? 'Password already saved for verification' : 'Password' ?>" minlength="8" <?= empty($isVerificationMode) ? 'required' : '' ?> <?= $currentUser !== null ? 'disabled' : '' ?>>
                            </div>

                            <div class="user-password-verify form-row">
                                <label for="confirm_password">Confirm password</label>
                                <input id="confirm_password" type="password" name="confirm_password" placeholder="<?= !empty($isVerificationMode) ? 'Confirmation not needed again unless you change the password' : 'Confirm Password' ?>" minlength="8" <?= empty($isVerificationMode) ? 'required' : '' ?> <?= $currentUser !== null ? 'disabled' : '' ?>>
                            </div>

                            <div class="mail-verify form-row">
                                <label for="verification_code">Verification code</label>
                                <input id="verification_code" type="text" name="verification_code" placeholder="Enter the 6-digit code after it arrives by email" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" value="<?= htmlspecialchars($form['verification_code'] ?? '', ENT_QUOTES, 'UTF-8') ?>" <?= $currentUser !== null ? 'disabled' : '' ?>>
                                <p class="form-help"><?= !empty($isVerificationMode) ? 'Enter the 6-digit verification code from your email. You do not need to type your password again unless you want to change it.' : 'Leave this blank the first time you submit. We will email you a 6-digit verification code.' ?></p>
                            </div>

                            <div class="account-actions">
                                <?php if ($currentUser !== null): ?>
                                    <a class="account-link account-link--button" href="forum_post_create.php">Create a post</a>
                                <?php else: ?>
                                    <button type="submit" class="account-submit" <?= $currentUser !== null ? 'disabled' : '' ?>><?= !empty($form['verification_code']) ? 'Verify and create account' : 'Send verification code' ?></button>
                                <?php endif; ?>
                            </div>

                            <div class="account-links">
                                <?php if ($currentUser === null): ?>
                                    <a class="account-link" href="forum_login.php">Already have an account? Sign in</a>
                                <?php else: ?>
                                    <a class="account-link" href="forum_logout.php">Sign out</a>
                                <?php endif; ?>
                            </div>
                        </form>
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

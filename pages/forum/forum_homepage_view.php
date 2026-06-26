<?php
/** @var string $profileUrl */
/** @var string $headerAvatarUrl */
/** @var string $currentTheme */

$profileUrl = $profileUrl ?? 'forum_account_creation.php';
$currentTheme = $currentTheme ?? 'aero';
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

<!--    do not touch this script at all i will be adding php if statements to it-->
<!--    to check if they have a existing account or not to go to the correct page -->
<!--    added this to make sure your ai does not touch my script at all, also do not touch -->
<!--    account creation at all, this includes the view or any css scripts to it-->
    <script src="../javascript/forum_account_creation.js" defer></script>
    <script src="../javascript/forum_settings.js" defer></script>
</head>
<body data-theme="<?= htmlspecialchars($currentTheme, ENT_QUOTES, 'UTF-8') ?>">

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
                <button class="theme-btn" id="themeBtn" hidden>🎨 Theme ▾</button>
                <div class="theme-menu" id="themeMenu">
                    <button class="theme-option">
                        🌿 Frutiger Aero
                    </button>
                    <button class="theme-option">
                        🌳 Frutiger Eco
                    </button>
                    <button class="theme-option">
                        🌊 Frutiger Aqua
                    </button>
                    <button class="theme-option">
                        🎶 Hatsune Miku
                    </button>
                    <button class="theme-option">
                        🥖 Kasane Teto
                    </button>
                    <button class="theme-option">
                        🤳 Akita Neru
                    </button>
                    <button class="theme-option">
                        ☭ Communism
                    </button>
                    <button class="theme-option">
                        Base-Blue
                    </button>

                </div>
            </div>
            <div class="profile-pic" title="Profile Picture" data-profile-url="<?= htmlspecialchars($profileUrl ?? 'forum_account_creation.php', ENT_QUOTES, 'UTF-8') ?>" data-avatar-url="<?= htmlspecialchars($headerAvatarUrl ?? '../../media/images/Form/defaltProfile.png', ENT_QUOTES, 'UTF-8') ?>"></div>
        </div>
    </div>

    <div class="window-body">
        <nav class="sidebar-nav">
            <a class="nav-btn active" href="forum_homepage.php">🏠 Home</a>
            <a class="nav-btn" href="forum_posts.php">📋 Posts</a>
            <a class="nav-btn" href="forum_post_create.php">✍️ Create Post</a>
            <a class="nav-btn" href="forum_search.php">🔍 Browse</a>
            <a class="nav-btn" href="forum_settings.php">⚙️ Settings</a>
        </nav>

        <div class="posts-panel">
            <div class="posts-banner">ANNOUNCEMENTS</div>
            <div class="posts-grid-container">
                <article class="welcome-card">
                    <header class="welcome-card-header">
                        <h2 class="welcome-card-title sr-only">OS-TRO</h2>
                        <pre class="welcome-ascii welcome-ascii-logo" aria-hidden="true">
 ██████╗  ███████╗      ████████╗ ██████╗   ██████╗
██╔═══██╗ ██╔════╝      ╚══██╔══╝ ██╔══██╗ ██╔═══██╗
██║   ██║ ███████╗ █████╗  ██║    ██████╔╝ ██║   ██║
██║   ██║ ╚════██║ ╚════╝  ██║    ██╔══██╗ ██║   ██║
╚██████╔╝ ███████║         ██║    ██║  ██║ ╚██████╔╝
 ╚═════╝  ╚══════╝         ╚═╝    ╚═╝  ╚═╝  ╚═════╝
</pre>
                        <p class="welcome-card-tagline">the one stop shop for all your os needs</p>
                    </header>

                    <hr class="welcome-card-divider">

                    <section class="welcome-card-section">
                        <h3 class="welcome-card-heading">◆ Our mission</h3>
                        <p>
                            We built OS-Tro to keep the look, feel and history of classic
                            operating systems alive. From the chunky chrome of Windows 95 to
                            the glossy bubbles of Frutiger Aero, every era left something
                            worth remembering, and we wanted one place where you can boot,
                            browse and talk about all of it.
                        </p>
                    </section>

                    <pre class="welcome-ascii welcome-ascii-rule" aria-hidden="true">
◇ ─── ◆ ─── ◇ ─── ◆ ─── ◇ ─── ◆ ─── ◇ ─── ◆ ─── ◇ ─── ◆ ─── ◇ ─── ◆ ─── ◇ ─── ◆ ─── ◇ ─── ◆ ─── ◇ ─── ◆ ─── ◇ ─── ◆ ─── ◇
</pre>

                    <section class="welcome-card-section">
                        <h3 class="welcome-card-heading">◆ What you'll find here</h3>
                        <p>
                            A virtual boot menu with playable recreations of multiple
                            operating systems, a forum to share posts and screenshots, user
                            profiles with custom avatars and themes, and a growing archive
                            of nostalgic media. Pick a theme, create an account, and start
                            exploring.
                        </p>
                    </section>

                    <section class="welcome-card-section">
                        <h3 class="welcome-card-heading">◆ Featured systems</h3>
                        <ul class="welcome-systems">
                            <li><span class="welcome-bullet">[+]</span> Windows 95</li>
                            <li><span class="welcome-bullet">[+]</span> Windows XP</li>
                            <li><span class="welcome-bullet">[+]</span> Windows 7</li>
                            <li><span class="welcome-bullet">[+]</span> Windows 10</li>
                            <li><span class="welcome-bullet">[+]</span> macOS</li>
                            <li><span class="welcome-bullet">[+]</span> Debian</li>
                            <li><span class="welcome-bullet">[+]</span> Ubuntu</li>
                            <li><span class="welcome-bullet">[+]</span> Linux Mint</li>
                            <li><span class="welcome-bullet">[+]</span> Arch Linux</li>
                        </ul>
                    </section>

                    <div class="welcome-terminal">
                        <div class="welcome-terminal-screen">
                            <div class="welcome-terminal-log" aria-hidden="true">
                                <div class="welcome-terminal-line"><span class="t-prompt">C:\&gt;</span> boot --os-tro</div>
                                <div class="welcome-terminal-line">&gt; [<span class="t-ok"> OK </span>] mounting archive</div>
                                <div class="welcome-terminal-line">&gt; [<span class="t-ok"> OK </span>] starting forum daemon</div>
                                <div class="welcome-terminal-line">&gt; [<span class="t-ok"> OK </span>] loading themes</div>
                                <div class="welcome-terminal-line">&gt; welcome, user_</div>
                            </div>
                            <a class="welcome-terminal-cmd" href="../../index.php" aria-label="Boot OS-Tro">
                                <span class="t-prompt" aria-hidden="true">C:\&gt;</span>
                                <span class="t-typed">boot_os_tro.exe</span>
                                <span class="t-caret" aria-hidden="true">▮</span>
                            </a>
                        </div>
                    </div>
                </article>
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

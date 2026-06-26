<?php
/** @var string $profileUrl */
/** @var string $headerAvatarUrl */
/** @var string $currentTheme */

require_once __DIR__ . '/../../lib/ForumTheme.php';

$profileUrl     = $profileUrl     ?? 'forum_account_creation.php';
$currentTheme   = $currentTheme   ?? ForumTheme::current();
$bodyClasses    = ForumTheme::bodyClasses();
$pageTitle      = 'Os-Tro Archive – Forum';
$activePage     = 'home';
?>
<!doctype html>
<html lang="en">
<?php include __DIR__ . '/_layout_head.php'; ?>
<body
    data-theme="<?= htmlspecialchars($currentTheme, ENT_QUOTES, 'UTF-8') ?>"
    <?= $bodyClasses !== '' ? 'class="' . htmlspecialchars($bodyClasses, ENT_QUOTES, 'UTF-8') . '"' : '' ?>
>

<div class="window">
    <?php include __DIR__ . '/_layout_header.php'; ?>

    <div class="window-body">
        <?php include __DIR__ . '/_layout_sidebar.php'; ?>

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


</body>
</html>

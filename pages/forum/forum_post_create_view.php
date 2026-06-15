<?php
/** @var array<int, string> $errors */
/** @var string $title */
/** @var string $bodyHtml */
/** @var int $isPublished */
/** @var array<string, mixed> $currentUser */

$viewErrors = isset($errors) && is_array($errors) ? $errors : [];
$viewTitle = isset($title) ? (string) $title : '';
$viewBodyHtml = isset($bodyHtml) ? (string) $bodyHtml : '';
$viewIsPublished = isset($isPublished) ? (int) $isPublished : 1;
$viewCurrentUser = isset($currentUser) && is_array($currentUser) ? $currentUser : ['username' => ''];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Os-Tro Archive – Create Post</title>
    <link rel="stylesheet" href="../css/forum/forum.css">
    <link rel="stylesheet" href="../css/forum/forum_post_create.css">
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
            <p>compose a new forum post</p>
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
            <div class="profile-pic" title="Profile Picture" data-profile-url="forum_profile.php"></div>
        </div>
    </div>

    <div class="window-body">
        <nav class="sidebar-nav">
            <a class="nav-btn" href="forum_homepage.php">🏠 Home</a>
            <a class="nav-btn" href="forum_posts.php">📋 Posts</a>
            <a class="nav-btn active" href="forum_post_create.php">✍️ Create Post</a>
            <button class="nav-btn">🔍 Browse</button>
            <button class="nav-btn">👥 Members</button>
            <button class="nav-btn">📢 News</button>
            <button class="nav-btn">⚙️ Settings</button>
        </nav>

        <div class="posts-panel compose-panel">
            <div class="posts-banner">NEW POST</div>

            <div class="compose-layout">
                <aside class="compose-sidebar">
                    <h2>Editor tips</h2>
                    <p>Use the toolbar to format your post, add code blocks, and paste images directly into the editor.</p>
                    <ul>
                        <li>Bold / italic / underline</li>
                        <li>Code blocks for snippets</li>
                        <li>Paste images from clipboard</li>
                        <li>Images are stored inline inside the post body</li>
                    </ul>
                    <p class="small-meta" style="margin-top:12px;">This page uses the main forum database connection.</p>
                </aside>

                <section class="compose-card">
                    <h2>Create post</h2>

                    <?php if ($viewErrors): ?>
                        <div class="error-box">
                            <strong>Please fix the following:</strong>
                            <ul>
                                <?php foreach ($viewErrors as $error): ?>
                                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form id="createPostForm" class="form-grid" method="post">
                        <div class="meta-grid">
                            <div class="form-row">
                                <label for="title">Title</label>
                                <input id="title" name="title" type="text" maxlength="160" required value="<?= htmlspecialchars($viewTitle, ENT_QUOTES, 'UTF-8') ?>">
                            </div>

                            <div class="form-row">
                                <label for="post_author">Post as</label>
                                <input id="post_author" type="text" value="<?= htmlspecialchars((string) ($viewCurrentUser['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" readonly>
                            </div>
                        </div>

                        <div class="form-row">
                            <label>Formatting</label>
                            <div class="toolbar">
                                <button type="button" class="toolbar-button" data-command="bold">Bold</button>
                                <button type="button" class="toolbar-button" data-command="italic">Italic</button>
                                <button type="button" class="toolbar-button" data-command="underline">Underline</button>
                                <button type="button" class="toolbar-button" data-command="insertUnorderedList">Bullets</button>
                                <button type="button" class="toolbar-button" data-command="insertOrderedList">Numbered</button>
                                <button type="button" class="toolbar-button" data-command="codeBlock">Code block</button>
                                <button type="button" class="toolbar-button" data-command="createLink">Link</button>
                            </div>
                            <div class="editor-wrap">
                                <div id="editorSurface" class="editor-surface" data-placeholder="Write your post here. You can paste images and add code blocks." contenteditable="true" spellcheck="true"></div>
                            </div>
                            <p class="helper-text">Tip: paste or drag an image directly into the editor to embed it inline. Code blocks automatically leave a blank line underneath so you can keep typing below them.</p>
                        </div>

                        <input id="bodyHtml" name="body_html" type="hidden" value="<?= htmlspecialchars($viewBodyHtml, ENT_QUOTES, 'UTF-8') ?>">

                        <div class="form-row">
                            <label>
                                <input name="is_published" type="checkbox" <?= $viewIsPublished === 1 ? 'checked' : '' ?>>
                                Publish now
                            </label>
                        </div>

                        <div class="action-row">
                            <button class="submit-button" type="submit">Create post</button>
                            <a class="secondary-button" href="forum_homepage.php">← Back to forum</a>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
</div>

<script src="../javascript/forum_post_create.js"></script>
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


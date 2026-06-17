<?php
/** @var array<int, array<string, mixed>> $posts */
/** @var array<int, array<string, mixed>> $people */
/** @var string $notice */
/** @var string $profileUrl */
/** @var string $headerAvatarUrl */
/** @var string $query */

$postItems = isset($posts) && is_array($posts) ? $posts : [];
$peopleItems = isset($people) && is_array($people) ? $people : [];
$noticeText = isset($notice) ? (string) $notice : '';
$profileTarget = isset($profileUrl) ? (string) $profileUrl : 'forum_account_creation.php';
$searchQuery = isset($query) ? (string) $query : '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Os-Tro Archive - Search</title>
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
            <div
                    class="profile-pic has-avatar"
                    title="Profile Picture"
                    data-profile-url="<?= htmlspecialchars($profileTarget, ENT_QUOTES, 'UTF-8') ?>"
                    data-avatar-url="<?= htmlspecialchars($headerAvatarUrl ?? '../../media/images/Form/defaltProfile.png', ENT_QUOTES, 'UTF-8') ?>"
                    style="background-image:url('<?= htmlspecialchars($headerAvatarUrl ?? '../../media/images/Form/defaltProfile.png', ENT_QUOTES, 'UTF-8') ?>'); background-size:cover; background-position:center; background-repeat:no-repeat;"
            ></div>
        </div>
    </div>

    <div class="window-body">
        <nav class="sidebar-nav">
            <a class="nav-btn" href="forum_homepage.php">🏠 Home</a>
            <a class="nav-btn" href="forum_posts.php">📋 Posts</a>
            <a class="nav-btn" href="forum_post_create.php">✍️ Create Post</a>
            <a class="nav-btn active" href="forum_search.php">🔍 Browse</a>
            <button class="nav-btn">👥 Members</button>
            <button class="nav-btn">📢 News</button>
            <button class="nav-btn">⚙️ Settings</button>
        </nav>

        <div class="search-panel">
            <div class="search-banner">SEARCH</div>

            <?php if ($noticeText !== ''): ?>
                <div style="margin: 12px 0 16px; padding: 10px 12px; border-radius: 10px; background: rgba(185, 238, 198, 0.72); border: 1px solid rgba(72, 160, 92, 0.45); color: #1b5a29; font-size: 14px;">
                    <?= htmlspecialchars($noticeText, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form class="search-form" method="get" action="forum_search.php">
                <input
                        class="search-input"
                        type="text"
                        name="q"
                        value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Search posts, usernames, or people..."
                        autocomplete="off"
                >
                <button class="search-btn" type="submit">Search</button>
            </form>

            <?php if ($searchQuery === ''): ?>
                <div class="empty-state">
                    Search for a post title, post text, or username to find posts and people.
                </div>
            <?php else: ?>
                <div class="results-meta">
                    Showing results for: <strong><?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?></strong>
                </div>

                <div class="results-section">
                    <h2 class="results-title">People</h2>

                    <?php if ($peopleItems === []): ?>
                        <div class="empty-state">No people matched your search.</div>
                    <?php else: ?>
                        <div class="people-grid">
                            <?php foreach ($peopleItems as $person): ?>
                                <?php
                                $personUrl = 'forum_profile.php?user_id=' . urlencode((string) $person['id']);
                                ?>
                                <a class="person-card" href="<?= htmlspecialchars($personUrl, ENT_QUOTES, 'UTF-8') ?>">
                                    <img
                                            class="person-avatar"
                                            src="<?= htmlspecialchars((string) ($person['avatar_url'] ?? '../../media/images/Form/defaltProfile.png'), ENT_QUOTES, 'UTF-8') ?>"
                                            alt="User"
                                            onerror="this.onerror=null;this.src='../../media/images/Form/defaltProfile.png';"
                                    >
                                    <div class="person-meta">
                                        <span class="person-name">@<?= htmlspecialchars((string) $person['username'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="person-sub">View profile</span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="results-section">
                    <h2 class="results-title">Posts</h2>

                    <?php if ($postItems === []): ?>
                        <div class="empty-state">No posts matched your search.</div>
                    <?php else: ?>
                        <div class="posts-grid-container">
                            <div class="posts-grid">
                                <?php foreach ($postItems as $post): ?>
                                    <?php $postUrl = 'forum_detail.php?id=' . urlencode((string) $post['id']); ?>
                                    <a class="post-card" href="<?= htmlspecialchars($postUrl, ENT_QUOTES, 'UTF-8') ?>" style="text-decoration:none; color:inherit; display:block;">
                                        <div class="card-header-strip" style="display:flex; align-items:center; justify-content:flex-start;">
                                            <img
                                                    class="avatar"
                                                    src="<?= htmlspecialchars((string) ($post['author_avatar_url'] ?? '../../media/images/Form/defaltProfile.png'), ENT_QUOTES, 'UTF-8') ?>"
                                                    alt="User"
                                                    onerror="this.onerror=null;this.src='../../media/images/Form/defaltProfile.png';"
                                            >
                                            <div class="card-meta" style="display:flex; flex-direction:column; align-items:flex-start; justify-content:center; text-align:left; min-width:0; flex:1;">
                                                <span class="meta-title" style="display:block; width:100%; text-align:left;"><?= htmlspecialchars((string) $post['title'], ENT_QUOTES, 'UTF-8') ?></span>
                                                <span class="meta-sub" style="display:block; width:100%; text-align:left;">@<?= htmlspecialchars((string) $post['username'], ENT_QUOTES, 'UTF-8') ?></span>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <?php
                                            $plainBody = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $post['body'])) ?? '');
                                            $preview = mb_strlen($plainBody) > 220 ? mb_substr($plainBody, 0, 220) . '...' : $plainBody;
                                            ?>
                                            <?= htmlspecialchars($preview, ENT_QUOTES, 'UTF-8') ?>
                                        </div>
                                        <div class="card-footer">
                                            <span class="card-tag">Open</span>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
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

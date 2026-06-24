<?php
/** @var array<string, mixed> $post */
/** @var array<int, array<string, mixed>> $comments */
/** @var array<int, array<string, mixed>> $postMedia */
/** @var array<int, string> $commentErrors */
/** @var string $renderedBodyHtml */
/** @var array<string, mixed>|null $currentUser */
/** @var string $profileUrl */
/** @var string $headerAvatarUrl */

$commentCount = isset($comments) ? count($comments) : 0;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Os-Tro Archive - Post Detail</title>
    <link rel="stylesheet" href="../css/forum/forum.css">
    <script src="../javascript/forum_account_creation.js" defer></script>
    <style>

    </style>
</head>
<body data-theme="aero">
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
            <div
                class="profile-pic has-avatar"
                title="Profile Picture"
                data-profile-url="<?= htmlspecialchars($profileUrl, ENT_QUOTES, 'UTF-8') ?>"
                data-avatar-url="<?= htmlspecialchars($headerAvatarUrl ?? '../../media/images/Form/defaltProfile.png', ENT_QUOTES, 'UTF-8') ?>"
                style="background-image:url('<?= htmlspecialchars($headerAvatarUrl ?? '../../media/images/Form/defaltProfile.png', ENT_QUOTES, 'UTF-8') ?>'); background-size:cover; background-position:center; background-repeat:no-repeat;"
            ></div>
        </div>
    </div>

    <div class="window-body">
        <nav class="sidebar-nav">
            <a class="nav-btn" href="forum_homepage.php">🏠 Home</a>
            <a class="nav-btn active" href="forum_posts.php">📋 Posts</a>
            <a class="nav-btn" href="forum_post_create.php">✍️ Create Post</a>
            <a class="nav-btn" href="forum_search.php">🔍 Browse</a>
            <button class="nav-btn">👥 Members</button>
            <button class="nav-btn">📢 News</button>
            <button class="nav-btn">⚙️ Settings</button>
        </nav>

        <div class="posts-panel">
            <div class="posts-banner">POST DETAIL</div>
            <div class="posts-grid-container">
                <div class="dv-layout">
                    <aside class="dv-user-card">
                        <div class="dv-avatar has-avatar" style="background-image:url('<?= htmlspecialchars((string) ($post['author_avatar_url'] ?? '../../media/images/Form/defaltProfile.png'), ENT_QUOTES, 'UTF-8') ?>'); background-size:cover; background-position:center; background-repeat:no-repeat;"></div>
                        <div class="dv-username-bar">
                            <a href="forum_profile.php?user_id=<?= urlencode((string) ($post['user_id'] ?? 0)) ?>" style="color:inherit; text-decoration:none;">@<?= htmlspecialchars((string) $post['username'], ENT_QUOTES, 'UTF-8') ?></a>
                        </div>
                        <div class="dv-user-meta">
                            <div class="dv-meta-line">Published: <?= htmlspecialchars((string) $post['created_at'], ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="dv-meta-line">Status: <?= (int) $post['is_published'] === 1 ? 'Public' : 'Draft' ?></div>
                        </div>
                    </aside>

                    <div class="dv-content-column">
                        <div class="dv-content-canvas">
                            <div class="dv-title-row">
                                <span class="dv-post-title"><?= htmlspecialchars((string) $post['title'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="dv-post-meta">Post #<?= (int) $post['id'] ?></span>
                            </div>
                            <div class="dv-scroll-area">
                                <div class="dv-content-block">
                                    <?= $renderedBodyHtml ?>
                                </div>
                            </div>
                        </div>

                        <?php if (!empty($postMedia)): ?>
                            <div class="dv-comments-section" style="margin-top: 12px;">
                                <div class="dv-comments-header">🖼️ Attached images</div>
                                <div class="attached-media-grid">
                                    <?php foreach ($postMedia as $media): ?>
                                        <?php if (($media['media_type'] ?? '') !== 'image') { continue; } ?>
                                        <?php $fullImagePath = ForumMediaPaths::forumPagePathFromStored((string) $media['media_path']); ?>
                                        <button type="button" class="attached-media-button" data-lightbox-src="<?= htmlspecialchars($fullImagePath, ENT_QUOTES, 'UTF-8') ?>">
                                            <img
                                                src="<?= htmlspecialchars($fullImagePath, ENT_QUOTES, 'UTF-8') ?>"
                                                alt="Post media thumbnail"
                                                class="attached-media-thumb"
                                                loading="lazy"
                                            >
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div id="comments" class="dv-comments-section">
                            <div class="dv-comments-header">💬 Comments (<?= $commentCount ?>)</div>

                            <?php if (!empty($commentErrors)): ?>
                                <div class="error-box" style="margin-bottom:12px;">
                                    <ul>
                                        <?php foreach ($commentErrors as $commentError): ?>
                                            <li><?= htmlspecialchars($commentError, ENT_QUOTES, 'UTF-8') ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <div class="dv-comments-list">
                                <?php if (empty($comments)): ?>
                                    <div class="dv-comment">
                                        <div class="dv-comment-body">No comments yet.</div>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($comments as $comment): ?>
                                        <div class="dv-comment">
                                            <div
                                                class="dv-comment-avatar has-avatar"
                                                style="background-image:url('<?= htmlspecialchars((string) ($comment['author_avatar_url'] ?? '../../media/images/Form/defaltProfile.png'), ENT_QUOTES, 'UTF-8') ?>'); background-size:cover; background-position:center; background-repeat:no-repeat;"
                                            ></div>
                                            <div class="dv-comment-body">
                                                <div class="dv-comment-meta">
                                                    <a class="dv-comment-author" href="forum_profile.php?user_id=<?= urlencode((string) ($comment['user_id'] ?? 0)) ?>" style="color:inherit; text-decoration:none;">@<?= htmlspecialchars((string) $comment['username'], ENT_QUOTES, 'UTF-8') ?></a>
                                                    <span class="dv-comment-time"><?= htmlspecialchars((string) $comment['created_at'], ENT_QUOTES, 'UTF-8') ?></span>
                                                </div>
                                                <div class="dv-comment-text"><?= nl2br(htmlspecialchars((string) $comment['body'], ENT_QUOTES, 'UTF-8')) ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>

                            <?php if ($currentUser !== null): ?>
                                <form class="dv-comment-compose" method="post" action="forum_detail.php?id=<?= (int) $post['id'] ?>#comments">
                                    <textarea class="dv-comment-input" name="comment_body" maxlength="2000" placeholder="Write a comment..." required style="min-height:90px;"></textarea>
                                    <button class="dv-comment-post-btn" type="submit">Post</button>
                                </form>
                            <?php else: ?>
                                <div class="dv-comment-compose">
                                    <a class="secondary-button" href="forum_login.php">Log in to comment</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const lightbox = document.getElementById('imageLightbox');
        const lightboxImage = document.getElementById('imageLightboxImg');
        const triggerButtons = document.querySelectorAll('[data-lightbox-src]');

        triggerButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const src = button.getAttribute('data-lightbox-src');
                if (!src || !lightbox || !lightboxImage) {
                    return;
                }

                lightboxImage.setAttribute('src', src);
                lightbox.classList.add('open');
            });
        });

        if (lightbox) {
            lightbox.addEventListener('click', function(event) {
                if (event.target === lightbox) {
                    lightbox.classList.remove('open');
                    if (lightboxImage) {
                        lightboxImage.setAttribute('src', '');
                    }
                }
            });
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && lightbox && lightbox.classList.contains('open')) {
                lightbox.classList.remove('open');
                if (lightboxImage) {
                    lightboxImage.setAttribute('src', '');
                }
            }
        });
    });
</script>
<div id="imageLightbox" class="image-lightbox" aria-hidden="true">
    <img id="imageLightboxImg" src="" alt="Attached image preview">
</div>
</body>
</html>

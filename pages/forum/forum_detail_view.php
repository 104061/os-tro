<?php
/** @var array<string, mixed> $post */
/** @var array<int, array<string, mixed>> $comments */
/** @var array<int, array<string, mixed>> $postMedia */
/** @var array<int, string> $commentErrors */
/** @var string $renderedBodyHtml */
/** @var array<string, mixed>|null $currentUser */
/** @var string $profileUrl */
/** @var string $headerAvatarUrl */
/** @var string $csrfToken */
/** @var string $flashNotice */
/** @var bool $isPostOwner */

require_once __DIR__ . '/../../lib/ForumTheme.php';
require_once __DIR__ . '/../../lib/ForumDateTime.php';

$commentCount  = isset($comments) ? count($comments) : 0;
$currentTheme  = $currentTheme ?? ForumTheme::current();
$bodyClasses   = ForumTheme::bodyClasses();
$pageTitle     = 'Os-Tro Archive – ' . (isset($post['title']) ? (string) $post['title'] : 'Post');
$activePage    = '';
$flashNotice   = $flashNotice ?? '';
$isPostOwner   = $isPostOwner ?? false;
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
            <div class="posts-banner">POST DETAIL</div>

            <?php if ($flashNotice !== ''): ?>
                <div class="flash-notice flash-success" role="status">
                    <?= htmlspecialchars($flashNotice, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <div class="posts-grid-container">
                <div class="dv-layout">
                    <aside class="dv-user-card">
                        <div class="dv-avatar has-avatar" style="background-image:url('<?= htmlspecialchars((string) ($post['author_avatar_url'] ?? '../../media/images/Form/defaltProfile.png'), ENT_QUOTES, 'UTF-8') ?>'); background-size:cover; background-position:center; background-repeat:no-repeat;"></div>
                        <div class="dv-username-bar">
                            <a href="forum_profile.php?user_id=<?= urlencode((string) ($post['user_id'] ?? 0)) ?>">@<?= htmlspecialchars((string) $post['username'], ENT_QUOTES, 'UTF-8') ?></a>
                        </div>
                        <div class="dv-user-meta">
                            <div class="dv-meta-line">
                                Posted
                                <span title="<?= htmlspecialchars(ForumDateTime::tooltip((string) $post['created_at']), ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars(ForumDateTime::relative((string) $post['created_at']), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>
                            <div class="dv-meta-line">💬 <?= (int) $commentCount ?> comment<?= $commentCount === 1 ? '' : 's' ?></div>
                        </div>

                        <?php if ($isPostOwner): ?>
                            <form method="post" class="dv-owner-actions" onsubmit="return confirm('Delete this post and all its comments? This cannot be undone.');">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="detail_action" value="post_delete">
                                <button class="dv-danger-btn" type="submit">🗑 Delete post</button>
                            </form>
                        <?php endif; ?>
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
                            <div class="dv-comments-section dv-media-section">
                                <div class="dv-comments-header">🖼️ Attached images (<?= count($postMedia) ?>)</div>
                                <div class="attached-media-grid">
                                    <?php foreach ($postMedia as $mediaIndex => $media): ?>
                                        <?php if (($media['media_type'] ?? '') !== 'image') { continue; } ?>
                                        <?php $fullImagePath = ForumMediaPaths::forumPagePathFromStored((string) $media['media_path']); ?>
                                        <button type="button" class="attached-media-button"
                                                data-lightbox-src="<?= htmlspecialchars($fullImagePath, ENT_QUOTES, 'UTF-8') ?>"
                                                data-lightbox-index="<?= (int) $mediaIndex ?>">
                                            <img
                                                src="<?= htmlspecialchars($fullImagePath, ENT_QUOTES, 'UTF-8') ?>"
                                                alt="Post image <?= (int) $mediaIndex + 1 ?>"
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
                                        <div class="dv-comment-body">No comments yet. Be the first!</div>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($comments as $comment): ?>
                                        <?php $commentOwn = $currentUser !== null && (int) $comment['user_id'] === (int) $currentUser['id']; ?>
                                        <div class="dv-comment" id="comment-<?= (int) $comment['id'] ?>">
                                            <div
                                                class="dv-comment-avatar has-avatar"
                                                style="background-image:url('<?= htmlspecialchars((string) ($comment['author_avatar_url'] ?? '../../media/images/Form/defaltProfile.png'), ENT_QUOTES, 'UTF-8') ?>'); background-size:cover; background-position:center; background-repeat:no-repeat;"
                                            ></div>
                                            <div class="dv-comment-body">
                                                <div class="dv-comment-meta">
                                                    <a class="dv-comment-author" href="forum_profile.php?user_id=<?= urlencode((string) ($comment['user_id'] ?? 0)) ?>">@<?= htmlspecialchars((string) $comment['username'], ENT_QUOTES, 'UTF-8') ?></a>
                                                    <a class="dv-comment-time" href="#comment-<?= (int) $comment['id'] ?>" title="<?= htmlspecialchars(ForumDateTime::tooltip((string) $comment['created_at']), ENT_QUOTES, 'UTF-8') ?>">
                                                        <?= htmlspecialchars(ForumDateTime::relative((string) $comment['created_at']), ENT_QUOTES, 'UTF-8') ?>
                                                    </a>

                                                    <?php if ($commentOwn): ?>
                                                        <form method="post" class="dv-comment-delete-form" onsubmit="return confirm('Delete this comment?');">
                                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                                            <input type="hidden" name="detail_action" value="comment_delete">
                                                            <input type="hidden" name="comment_id" value="<?= (int) $comment['id'] ?>">
                                                            <button type="submit" class="dv-comment-delete-btn" aria-label="Delete this comment">×</button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="dv-comment-text"><?= nl2br(htmlspecialchars((string) $comment['body'], ENT_QUOTES, 'UTF-8')) ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>

                            <?php if ($currentUser !== null): ?>
                                <form class="dv-comment-compose" method="post" action="forum_detail.php?id=<?= (int) $post['id'] ?>#comments">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="detail_action" value="comment_create">
                                    <textarea
                                        class="dv-comment-input"
                                        id="commentBody"
                                        name="comment_body"
                                        maxlength="2000"
                                        placeholder="Write a comment..."
                                        required
                                    ></textarea>
                                    <div class="dv-comment-row">
                                        <span class="char-counter" data-counter-for="commentBody" data-max="2000">0 / 2000</span>
                                        <button class="dv-comment-post-btn" type="submit">Post comment</button>
                                    </div>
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

<div id="imageLightbox" class="image-lightbox" aria-hidden="true">
    <button type="button" class="image-lightbox-close" id="imageLightboxClose" aria-label="Close image preview">×</button>
    <button type="button" class="image-lightbox-nav image-lightbox-prev" id="imageLightboxPrev" aria-label="Previous image">‹</button>
    <img id="imageLightboxImg" src="" alt="Attached image preview">
    <button type="button" class="image-lightbox-nav image-lightbox-next" id="imageLightboxNext" aria-label="Next image">›</button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // ── Lightbox with prev/next/close ──
        var lightbox = document.getElementById('imageLightbox');
        var lightboxImage = document.getElementById('imageLightboxImg');
        var closeBtn = document.getElementById('imageLightboxClose');
        var prevBtn = document.getElementById('imageLightboxPrev');
        var nextBtn = document.getElementById('imageLightboxNext');
        var triggerButtons = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox-src]'));
        var sources = triggerButtons.map(function (b) { return b.getAttribute('data-lightbox-src'); });
        var currentIndex = -1;

        function open(index) {
            if (!lightbox || !lightboxImage || index < 0 || index >= sources.length) return;
            currentIndex = index;
            lightboxImage.setAttribute('src', sources[index]);
            lightbox.classList.add('open');
            lightbox.setAttribute('aria-hidden', 'false');
            if (prevBtn) prevBtn.hidden = sources.length <= 1;
            if (nextBtn) nextBtn.hidden = sources.length <= 1;
        }

        function close() {
            if (!lightbox) return;
            lightbox.classList.remove('open');
            lightbox.setAttribute('aria-hidden', 'true');
            if (lightboxImage) lightboxImage.setAttribute('src', '');
            currentIndex = -1;
        }

        function step(delta) {
            if (currentIndex < 0 || sources.length === 0) return;
            var next = (currentIndex + delta + sources.length) % sources.length;
            open(next);
        }

        triggerButtons.forEach(function (button, index) {
            button.addEventListener('click', function () { open(index); });
        });
        if (closeBtn) closeBtn.addEventListener('click', close);
        if (prevBtn) prevBtn.addEventListener('click', function () { step(-1); });
        if (nextBtn) nextBtn.addEventListener('click', function () { step(1); });

        if (lightbox) {
            lightbox.addEventListener('click', function (event) {
                if (event.target === lightbox) close();
            });
        }

        document.addEventListener('keydown', function (event) {
            if (!lightbox || !lightbox.classList.contains('open')) return;
            if (event.key === 'Escape') close();
            if (event.key === 'ArrowLeft') step(-1);
            if (event.key === 'ArrowRight') step(1);
        });

        // ── Comment char counter + textarea auto-grow ──
        var commentBody = document.getElementById('commentBody');
        var commentCounter = document.querySelector('[data-counter-for="commentBody"]');
        if (commentBody) {
            var resize = function () {
                commentBody.style.height = 'auto';
                commentBody.style.height = Math.min(commentBody.scrollHeight, 360) + 'px';
            };
            var update = function () {
                if (commentCounter) {
                    var max = parseInt(commentCounter.dataset.max, 10) || 2000;
                    commentCounter.textContent = commentBody.value.length + ' / ' + max;
                    commentCounter.classList.toggle('over', commentBody.value.length >= max);
                }
                resize();
            };
            commentBody.addEventListener('input', update);
            update();
        }
    });
</script>
</body>
</html>

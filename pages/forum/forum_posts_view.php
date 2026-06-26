<?php
/** @var array<int, array<string, mixed>> $posts */
/** @var string $notice */
/** @var string $profileUrl */
/** @var string $headerAvatarUrl */
/** @var string $sort */
/** @var bool $onlyMine */
/** @var int $page */
/** @var int $totalPages */
/** @var int $totalPosts */
/** @var array<string, mixed>|null $currentUser */

require_once __DIR__ . '/../../lib/ForumTheme.php';
require_once __DIR__ . '/../../lib/ForumDateTime.php';

$postItems     = isset($posts) && is_array($posts) ? $posts : [];
$noticeText    = isset($notice) ? (string) $notice : '';
$profileUrl    = $profileUrl ?? 'forum_account_creation.php';
$currentTheme  = $currentTheme ?? ForumTheme::current();
$bodyClasses   = ForumTheme::bodyClasses();
$pageTitle     = 'Os-Tro Archive – Posts';
$activePage    = 'posts';
$isLoggedIn    = isset($currentUser) && $currentUser !== null;

/**
 * Helper: build a query string for the sort/filter/pagination links while
 * preserving the other currently-active params.
 */
$buildPostsUrl = static function (array $overrides) use ($sort, $onlyMine, $page): string {
    $params = array_filter([
        'sort' => $overrides['sort'] ?? $sort,
        'mine' => ($overrides['mine'] ?? $onlyMine) ? '1' : null,
        'page' => $overrides['page'] ?? null,
    ], static fn($v) => $v !== null && $v !== '' && $v !== false);

    return 'forum_posts.php' . ($params ? '?' . http_build_query($params) : '');
};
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
            <div class="posts-banner">POSTS</div>

            <?php if ($noticeText !== ''): ?>
                <div class="flash-notice flash-success" role="status">
                    <?= htmlspecialchars($noticeText, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <div class="posts-toolbar">
                <div class="posts-sort-tabs" role="tablist" aria-label="Sort posts">
                    <a class="posts-tab<?= $sort === 'latest' ? ' active' : '' ?>"
                       href="<?= htmlspecialchars($buildPostsUrl(['sort' => 'latest', 'page' => null]), ENT_QUOTES, 'UTF-8') ?>"
                       role="tab" aria-selected="<?= $sort === 'latest' ? 'true' : 'false' ?>">Latest</a>
                    <a class="posts-tab<?= $sort === 'popular' ? ' active' : '' ?>"
                       href="<?= htmlspecialchars($buildPostsUrl(['sort' => 'popular', 'page' => null]), ENT_QUOTES, 'UTF-8') ?>"
                       role="tab" aria-selected="<?= $sort === 'popular' ? 'true' : 'false' ?>">Popular</a>
                    <a class="posts-tab<?= $sort === 'oldest' ? ' active' : '' ?>"
                       href="<?= htmlspecialchars($buildPostsUrl(['sort' => 'oldest', 'page' => null]), ENT_QUOTES, 'UTF-8') ?>"
                       role="tab" aria-selected="<?= $sort === 'oldest' ? 'true' : 'false' ?>">Oldest</a>
                </div>

                <?php if ($isLoggedIn): ?>
                    <a class="posts-filter-toggle<?= $onlyMine ? ' active' : '' ?>"
                       href="<?= htmlspecialchars($buildPostsUrl(['mine' => !$onlyMine, 'page' => null]), ENT_QUOTES, 'UTF-8') ?>">
                        <?= $onlyMine ? '✓ Only my posts' : 'Only my posts' ?>
                    </a>
                <?php endif; ?>

                <div class="posts-toolbar-spacer"></div>

                <span class="posts-total">
                    <?= (int) $totalPosts ?> post<?= (int) $totalPosts === 1 ? '' : 's' ?>
                </span>
            </div>

            <div class="posts-grid-container">
                <?php if ($postItems === []): ?>
                    <div class="feed-empty">
                        <?php if ($onlyMine): ?>
                            <strong>You haven't posted anything yet.</strong><br>
                            <a href="forum_post_create.php">Create your first post →</a>
                        <?php else: ?>
                            <strong>No posts yet.</strong><br>
                            Be the first to publish something —
                            <a href="<?= $isLoggedIn ? 'forum_post_create.php' : 'forum_account_creation.php' ?>">
                                <?= $isLoggedIn ? 'create a post' : 'create an account' ?> →
                            </a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="posts-grid">
                        <?php foreach ($postItems as $post): ?>
                            <?php
                            $postUrl = 'forum_detail.php?id=' . urlencode((string) $post['id']);
                            $authorUrl = 'forum_profile.php?user_id=' . urlencode((string) ($post['user_id'] ?? 0));
                            $plainBody = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $post['body'])) ?? '');
                            $preview = mb_strlen($plainBody) > 220 ? mb_substr($plainBody, 0, 220) . '…' : $plainBody;
                            $commentCount = (int) ($post['comment_count'] ?? 0);
                            $mediaCount = (int) ($post['media_count'] ?? 0);
                            $createdAt = (string) ($post['created_at'] ?? '');
                            ?>
                            <article class="post-card">
                                <a class="post-card-link" href="<?= htmlspecialchars($postUrl, ENT_QUOTES, 'UTF-8') ?>" aria-label="Open post: <?= htmlspecialchars((string) $post['title'], ENT_QUOTES, 'UTF-8') ?>"></a>
                                <div class="card-header-strip">
                                    <img
                                        class="avatar"
                                        src="<?= htmlspecialchars((string) ($post['author_avatar_url'] ?? '../../media/images/Form/defaltProfile.png'), ENT_QUOTES, 'UTF-8') ?>"
                                        alt="Avatar of @<?= htmlspecialchars((string) $post['username'], ENT_QUOTES, 'UTF-8') ?>"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='../../media/images/Form/defaltProfile.png';"
                                    >
                                    <div class="card-meta">
                                        <span class="meta-title"><?= htmlspecialchars((string) $post['title'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <a class="meta-sub" href="<?= htmlspecialchars($authorUrl, ENT_QUOTES, 'UTF-8') ?>">
                                            @<?= htmlspecialchars((string) $post['username'], ENT_QUOTES, 'UTF-8') ?>
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <?= htmlspecialchars($preview, ENT_QUOTES, 'UTF-8') ?>
                                </div>
                                <div class="card-footer">
                                    <span class="card-time" title="<?= htmlspecialchars(ForumDateTime::tooltip($createdAt), ENT_QUOTES, 'UTF-8') ?>">
                                        🕒 <?= htmlspecialchars(ForumDateTime::relative($createdAt), ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                    <span class="card-tag" title="<?= $commentCount ?> comment<?= $commentCount === 1 ? '' : 's' ?>">
                                        💬 <?= $commentCount ?>
                                    </span>
                                    <?php if ($mediaCount > 0): ?>
                                        <span class="card-tag" title="<?= $mediaCount ?> image<?= $mediaCount === 1 ? '' : 's' ?>">
                                            🖼️ <?= $mediaCount ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <nav class="posts-pagination" aria-label="Posts pagination">
                            <?php if ($page > 1): ?>
                                <a class="posts-page-btn" href="<?= htmlspecialchars($buildPostsUrl(['page' => $page - 1]), ENT_QUOTES, 'UTF-8') ?>">‹ Prev</a>
                            <?php else: ?>
                                <span class="posts-page-btn disabled" aria-disabled="true">‹ Prev</span>
                            <?php endif; ?>

                            <span class="posts-page-info">Page <?= $page ?> of <?= $totalPages ?></span>

                            <?php if ($page < $totalPages): ?>
                                <a class="posts-page-btn" href="<?= htmlspecialchars($buildPostsUrl(['page' => $page + 1]), ENT_QUOTES, 'UTF-8') ?>">Next ›</a>
                            <?php else: ?>
                                <span class="posts-page-btn disabled" aria-disabled="true">Next ›</span>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>


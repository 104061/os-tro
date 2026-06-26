<?php
/** @var array<int, array<string, mixed>> $posts */
/** @var array<int, array<string, mixed>> $people */
/** @var string $notice */
/** @var string $profileUrl */
/** @var string $headerAvatarUrl */
/** @var string $query */

require_once __DIR__ . '/../../lib/ForumTheme.php';
require_once __DIR__ . '/../../lib/ForumDateTime.php';

$postItems     = isset($posts) && is_array($posts) ? $posts : [];
$peopleItems   = isset($people) && is_array($people) ? $people : [];
$noticeText    = isset($notice) ? (string) $notice : '';
$profileUrl    = $profileUrl ?? 'forum_account_creation.php';
$searchQuery   = isset($query) ? (string) $query : '';
$currentTheme  = $currentTheme ?? ForumTheme::current();
$bodyClasses   = ForumTheme::bodyClasses();
$pageTitle     = 'Os-Tro Archive – Search';
$activePage    = 'search';

/** Wrap matching substrings in <mark> for highlighted hits in result text. */
$highlight = static function (string $text, string $needle): string {
    if ($needle === '') {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
    $escapedNeedle = preg_quote($needle, '/');
    $escapedText = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    return preg_replace('/(' . $escapedNeedle . ')/iu', '<mark class="search-hit">$1</mark>', $escapedText) ?? $escapedText;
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

        <div class="search-panel">
            <div class="search-banner">SEARCH</div>

            <?php if ($noticeText !== ''): ?>
                <div class="flash-notice flash-warn" role="status">
                    <?= htmlspecialchars($noticeText, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form class="search-form" method="get" action="forum_search.php" role="search">
                <input
                    class="search-input"
                    type="text"
                    name="q"
                    value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Search posts, usernames, or people..."
                    autocomplete="off"
                    maxlength="100"
                    aria-label="Search the forum"
                >
                <button class="search-btn" type="submit">Search</button>
            </form>

            <?php if ($searchQuery === ''): ?>
                <div class="empty-state">
                    <strong>What are you looking for?</strong><br>
                    Type a post title, body text, or username to find posts and people.
                </div>
            <?php else: ?>
                <div class="results-meta">
                    Showing results for: <strong><?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?></strong>
                    (<?= count($peopleItems) ?> people, <?= count($postItems) ?> posts)
                </div>

                <div class="results-section">
                    <h2 class="results-title">People</h2>

                    <?php if ($peopleItems === []): ?>
                        <div class="empty-state">No people matched your search.</div>
                    <?php else: ?>
                        <div class="people-grid">
                            <?php foreach ($peopleItems as $person): ?>
                                <?php $personUrl = 'forum_profile.php?user_id=' . urlencode((string) $person['id']); ?>
                                <a class="person-card" href="<?= htmlspecialchars($personUrl, ENT_QUOTES, 'UTF-8') ?>">
                                    <img
                                        class="person-avatar"
                                        src="<?= htmlspecialchars((string) ($person['avatar_url'] ?? '../../media/images/Form/defaltProfile.png'), ENT_QUOTES, 'UTF-8') ?>"
                                        alt="Avatar of @<?= htmlspecialchars((string) $person['username'], ENT_QUOTES, 'UTF-8') ?>"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='../../media/images/Form/defaltProfile.png';"
                                    >
                                    <div class="person-meta">
                                        <span class="person-name">@<?= $highlight((string) $person['username'], $searchQuery) ?></span>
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
                                    <?php
                                    $postUrl = 'forum_detail.php?id=' . urlencode((string) $post['id']);
                                    $authorUrl = 'forum_profile.php?user_id=' . urlencode((string) ($post['user_id'] ?? 0));
                                    $plainBody = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $post['body'])) ?? '');
                                    $preview = mb_strlen($plainBody) > 220 ? mb_substr($plainBody, 0, 220) . '…' : $plainBody;
                                    $createdAt = (string) ($post['created_at'] ?? '');
                                    ?>
                                    <article class="post-card">
                                        <a class="post-card-link" href="<?= htmlspecialchars($postUrl, ENT_QUOTES, 'UTF-8') ?>" aria-label="Open post: <?= htmlspecialchars((string) $post['title'], ENT_QUOTES, 'UTF-8') ?>"></a>
                                        <div class="card-header-strip">
                                            <img class="avatar"
                                                 src="<?= htmlspecialchars((string) ($post['author_avatar_url'] ?? '../../media/images/Form/defaltProfile.png'), ENT_QUOTES, 'UTF-8') ?>"
                                                 alt="Avatar of @<?= htmlspecialchars((string) $post['username'], ENT_QUOTES, 'UTF-8') ?>"
                                                 loading="lazy"
                                                 onerror="this.onerror=null;this.src='../../media/images/Form/defaltProfile.png';">
                                            <div class="card-meta">
                                                <span class="meta-title"><?= $highlight((string) $post['title'], $searchQuery) ?></span>
                                                <a class="meta-sub" href="<?= htmlspecialchars($authorUrl, ENT_QUOTES, 'UTF-8') ?>">
                                                    @<?= $highlight((string) $post['username'], $searchQuery) ?>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <?= $highlight($preview, $searchQuery) ?>
                                        </div>
                                        <div class="card-footer">
                                            <span class="card-time" title="<?= htmlspecialchars(ForumDateTime::tooltip($createdAt), ENT_QUOTES, 'UTF-8') ?>">
                                                🕒 <?= htmlspecialchars(ForumDateTime::relative($createdAt), ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>


</body>
</html>

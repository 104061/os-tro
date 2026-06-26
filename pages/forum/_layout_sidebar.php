<?php
/**
 * Shared left-rail navigation. Set $activePage to one of:
 *   'home' | 'posts' | 'create' | 'search' | 'settings'
 *
 * @var string $activePage
 */

$activePage = $activePage ?? '';

$navItems = [
    ['home',     'forum_homepage.php',    '🏠 Home'],
    ['posts',    'forum_posts.php',       '📋 Posts'],
    ['create',   'forum_post_create.php', '✍️ Create Post'],
    ['search',   'forum_search.php',      '🔍 Browse'],
    ['settings', 'forum_settings.php',    '⚙️ Settings'],
];
?>
<nav class="sidebar-nav" aria-label="Forum navigation">
    <?php foreach ($navItems as [$key, $href, $label]): ?>
        <a
            class="nav-btn<?= $activePage === $key ? ' active' : '' ?>"
            href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>"
            <?= $activePage === $key ? 'aria-current="page"' : '' ?>
        ><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></a>
    <?php endforeach; ?>
</nav>


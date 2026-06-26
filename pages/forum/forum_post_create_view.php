<?php
/** @var array<int, string> $errors */
/** @var string $title */
/** @var string $bodyHtml */
/** @var array<string, mixed> $currentUser */
/** @var string $headerAvatarUrl */
/** @var string $profileUrl */
/** @var string $csrfToken */

require_once __DIR__ . '/../../lib/ForumTheme.php';
require_once __DIR__ . '/../../lib/ForumCsrf.php';

$viewErrors      = isset($errors) && is_array($errors) ? $errors : [];
$viewTitle       = isset($title) ? (string) $title : '';
$viewBodyHtml    = isset($bodyHtml) ? (string) $bodyHtml : '';
$viewCurrentUser = isset($currentUser) && is_array($currentUser) ? $currentUser : ['username' => ''];
$profileUrl      = $profileUrl ?? 'forum_profile.php';
$currentTheme    = $currentTheme ?? ForumTheme::current();
$bodyClasses     = ForumTheme::bodyClasses();
$pageTitle       = 'Os-Tro Archive – Create Post';
$activePage      = 'create';
$extraScripts    = ['../javascript/forum_post_create.js'];
?>
<!doctype html>
<html lang="en">
<?php include __DIR__ . '/_layout_head.php'; ?>
<body
    data-theme="<?= htmlspecialchars($currentTheme, ENT_QUOTES, 'UTF-8') ?>"
    <?= $bodyClasses !== '' ? 'class="' . htmlspecialchars($bodyClasses, ENT_QUOTES, 'UTF-8') . '"' : '' ?>
>

<div class="window">
    <?php
    $headerSubtitle = 'compose a new forum post';
    include __DIR__ . '/_layout_header.php';
    ?>

    <div class="window-body">
        <?php include __DIR__ . '/_layout_sidebar.php'; ?>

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
                        <li>Drag images into the editor</li>
                        <li>JPG, PNG, GIF, WEBP — max 5MB each</li>
                    </ul>
                    <p class="small-meta" style="margin-top:12px;">Drafts are kept locally in your browser while you write.</p>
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

                    <form id="createPostForm" class="form-grid" method="post" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? ForumCsrf::token('post_create'), ENT_QUOTES, 'UTF-8') ?>">

                        <div class="meta-grid">
                            <div class="form-row">
                                <label for="title">Title</label>
                                <input id="title" name="title" type="text" maxlength="160" required value="<?= htmlspecialchars($viewTitle, ENT_QUOTES, 'UTF-8') ?>">
                                <span class="char-counter" data-counter-for="title" data-max="160">0 / 160</span>
                            </div>

                            <div class="form-row">
                                <label for="post_author">Post as</label>
                                <input id="post_author" type="text" value="<?= htmlspecialchars((string) ($viewCurrentUser['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" readonly>
                            </div>
                        </div>

                        <div class="form-row">
                            <label>Formatting</label>
                            <div class="toolbar">
                                <button type="button" class="toolbar-button" data-command="bold" title="Bold (Ctrl+B)">Bold</button>
                                <button type="button" class="toolbar-button" data-command="italic" title="Italic (Ctrl+I)">Italic</button>
                                <button type="button" class="toolbar-button" data-command="underline" title="Underline (Ctrl+U)">Underline</button>
                                <button type="button" class="toolbar-button" data-command="insertUnorderedList">Bullets</button>
                                <button type="button" class="toolbar-button" data-command="insertOrderedList">Numbered</button>
                                <button type="button" class="toolbar-button" data-command="codeBlock">Code block</button>
                                <button type="button" class="toolbar-button" data-command="createLink" title="Link (Ctrl+K)">Link</button>
                            </div>
                            <div class="editor-wrap">
                                <div id="editorSurface" class="editor-surface" data-placeholder="Write your post here. You can paste or drop images and add code blocks." contenteditable="true" spellcheck="true"></div>
                            </div>
                            <p class="helper-text">Tip: paste or drag an image directly into the editor to embed it inline. Code blocks automatically leave a blank line underneath so you can keep typing below them.</p>
                        </div>

                        <input id="bodyHtml" name="body_html" type="hidden" value="<?= htmlspecialchars($viewBodyHtml, ENT_QUOTES, 'UTF-8') ?>">

                        <div class="action-row">
                            <button class="submit-button" type="submit">Publish post</button>
                            <a class="secondary-button" href="forum_posts.php">← Back to posts</a>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
</div>

<script>
    // Small client-side helpers: character counter + local draft auto-save.
    (function () {
        var titleInput = document.getElementById('title');
        var counter = document.querySelector('[data-counter-for="title"]');
        var editorSurface = document.getElementById('editorSurface');
        var bodyHtmlInput = document.getElementById('bodyHtml');
        var form = document.getElementById('createPostForm');
        var DRAFT_KEY = 'ostro_forum_post_draft_v1';

        if (titleInput && counter) {
            var update = function () {
                counter.textContent = titleInput.value.length + ' / ' + counter.dataset.max;
                counter.classList.toggle('over', titleInput.value.length >= parseInt(counter.dataset.max, 10));
            };
            titleInput.addEventListener('input', update);
            update();
        }

        if (titleInput && editorSurface) {
            try {
                var saved = JSON.parse(localStorage.getItem(DRAFT_KEY) || 'null');
                if (saved && typeof saved === 'object') {
                    if (!titleInput.value && saved.title) titleInput.value = saved.title;
                    if (saved.body && !editorSurface.innerHTML.trim()) {
                        editorSurface.innerHTML = saved.body;
                        if (bodyHtmlInput) bodyHtmlInput.value = saved.body;
                    }
                }
            } catch (e) { /* ignore corrupt draft */ }

            var saveDraft = function () {
                try {
                    localStorage.setItem(DRAFT_KEY, JSON.stringify({
                        title: titleInput.value,
                        body: editorSurface.innerHTML
                    }));
                } catch (e) { /* quota exceeded — ignore */ }
            };

            titleInput.addEventListener('input', saveDraft);
            editorSurface.addEventListener('input', saveDraft);

            if (form) {
                form.addEventListener('submit', function () {
                    try { localStorage.removeItem(DRAFT_KEY); } catch (e) {}
                });
            }
        }
    })();
</script>

</body>
</html>


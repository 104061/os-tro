<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

/** @var PDO $pdo */
$currentUser = current_user($pdo);
$pageTitle = 'Home';

if (isset($_GET['reset']) && $_GET['reset'] === '1') {
    $notice = 'Test database reset complete.';
}

include __DIR__ . '/_layout_top.php';
?>

<div class="card">
    <h2>Welcome</h2>
    <p>This is a sandbox profile system for testing users, profiles, and posts with images.</p>
    <?php if (!empty($notice)): ?>
        <div class="notice"><?php echo h($notice); ?></div>
    <?php endif; ?>
</div>

<div class="card">
    <h3>Quick actions</h3>
    <?php if ($currentUser): ?>
        <p>Manage your profile and create posts from the menu above.</p>
    <?php else: ?>
        <p>Create a test user and start posting.</p>
    <?php endif; ?>
    <form method="post" action="reset.php" onsubmit="return confirm('Reset test database and uploads?');">
        <button class="button secondary" type="submit">Reset test database</button>
    </form>
</div>

<?php include __DIR__ . '/_layout_bottom.php'; ?>

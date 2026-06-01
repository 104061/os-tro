<?php
/** @var array|null $currentUser */
/** @var string $pageTitle */
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($pageTitle ?? 'Test Profiles'); ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="site-title">Test Profile System</div>
    <nav class="site-nav">
        <a href="index.php">Home</a>
        <a href="posts.php">Posts</a>
        <?php if ($currentUser): ?>
            <a href="post_create.php">New Post</a>
            <a href="profile_edit.php">Edit Profile</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
    <?php if ($currentUser): ?>
        <div class="site-user">Logged in as <?php echo h($currentUser['display_name'] ?: $currentUser['username']); ?></div>
    <?php endif; ?>
</header>
<main class="site-main">


<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';

$pdo = DB::getConnection();
ForumAuth::startSession();
$currentUser = ForumAuth::requireLogin($pdo, 'forum_login.php');
$profileUrl = 'forum_profile.php';
$notice = 'This is a placeholder profile page so you can test the profile button redirect.';

include __DIR__ . '/forum_profile_view.php';


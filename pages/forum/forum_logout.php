<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/ForumAuth.php';

ForumAuth::startSession();
ForumAuth::logoutUser();

header('Location: forum_homepage.php?logged_out=1');
exit;


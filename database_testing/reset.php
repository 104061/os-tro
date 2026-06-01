<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

DbTestHelper::resetTestDatabase();
clear_uploads();

session_destroy();
redirect('index.php?reset=1');


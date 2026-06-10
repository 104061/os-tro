<?php
require_once __DIR__ . '/../../lib/db.php';

$pdo = DB::getConnection();

function getAllPosts(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT * FROM forum_posts ORDER by created_at DESC ");

    return $stmt->fetchAll();

}

print_r(getAllPosts($pdo));













include("forum_homepage_view.php");
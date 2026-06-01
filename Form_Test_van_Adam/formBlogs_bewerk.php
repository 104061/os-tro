<?php

require_once __DIR__ . '/../lib/db.php';

$db = new ReflectionClass('DB'); // only if getPosts is non-static
$posts = DB::fetchAll("SELECT * FROM posts");

foreach ($posts as $post) {
    echo "
        <div class='post'>
            <h2>{$post['title']}</h2>
            <p>{$post['content']}</p>
        </div>
    ";
}
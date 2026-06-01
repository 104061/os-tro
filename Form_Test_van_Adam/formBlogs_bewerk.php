<?php


require_once __DIR__ . '/../lib/db.php';

$errors = [];






try {




} catch (Exception $e) {
    echo '<!doctype html><html lang="en"><head><meta charset="UTF-8"><title>Form</title></head><body>';
    echo '<p>Database fout: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p><a href="form.php">Terug</a></p>';
    echo '</body></html>';
}
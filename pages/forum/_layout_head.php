<?php
/**
 * Shared <head> for forum pages.
 * Set $pageTitle and optionally $extraScripts before including.
 *
 * @var string $pageTitle
 * @var array<int, string> $extraScripts
 */

$pageTitle    = $pageTitle    ?? 'Os-Tro Archive – Forum';
$extraScripts = $extraScripts ?? [];
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="OS-Tro Archive — a community for retro and modern operating systems.">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../css/forum/forum.css">
    <script src="../javascript/forum_account_creation.js" defer></script>
    <script src="../javascript/forum_settings.js" defer></script>
    <?php foreach ($extraScripts as $extraScript): ?>
        <script src="<?= htmlspecialchars((string) $extraScript, ENT_QUOTES, 'UTF-8') ?>" defer></script>
    <?php endforeach; ?>
</head>


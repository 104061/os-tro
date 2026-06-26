<?php
/**
 * Shared window header (globe + title + profile picture).
 * The theme dropdown that used to live here has been removed — the real
 * theme switcher is on the settings page under "Appearance".
 *
 * @var string $headerTitle
 * @var string $headerSubtitle
 * @var string $profileUrl
 * @var string $headerAvatarUrl
 */

$headerTitle     = $headerTitle     ?? 'Os-Tro Archive';
$headerSubtitle  = $headerSubtitle  ?? 'the one stop shop for all your os needs';
$profileUrl      = $profileUrl      ?? 'forum_account_creation.php';
$headerAvatarUrl = $headerAvatarUrl ?? '../../media/images/Form/defaltProfile.png';
?>
<div class="window-header">
    <div class="globe-wrap">
        <svg class="globe-svg" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <defs>
                <radialGradient id="gBg" cx="38%" cy="32%" r="65%">
                    <stop offset="0%" stop-color="#70d2f8"/>
                    <stop offset="100%" stop-color="#1260c4"/>
                </radialGradient>
            </defs>
            <circle cx="32" cy="32" r="30" fill="url(#gBg)" stroke="rgba(255,255,255,0.55)" stroke-width="1.5"/>
            <ellipse cx="32" cy="32" rx="30" ry="10" fill="none" stroke="rgba(255,255,255,0.28)" stroke-width="1"/>
            <ellipse cx="32" cy="32" rx="30" ry="20" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="1"/>
            <ellipse cx="32" cy="32" rx="13" ry="30" fill="none" stroke="rgba(255,255,255,0.25)" stroke-width="1"/>
            <line x1="32" y1="2" x2="32" y2="62" stroke="rgba(255,255,255,0.25)" stroke-width="1"/>
            <path d="M18 19 Q24 13 33 17 L35 26 Q27 30 18 25 Z" fill="#3dbe52" opacity="0.9"/>
            <path d="M30 28 Q38 22 47 27 L48 37 Q39 42 30 36 Z" fill="#3dbe52" opacity="0.9"/>
            <path d="M12 31 Q17 27 22 31 L22 39 Q16 41 12 37 Z" fill="#3dbe52" opacity="0.9"/>
            <path d="M35 41 Q39 39 43 41 L42 46 Q38 47 35 44 Z" fill="#3dbe52" opacity="0.9"/>
            <ellipse cx="22" cy="20" rx="7" ry="5" fill="rgba(255,255,255,0.2)" transform="rotate(-20 22 20)"/>
        </svg>
    </div>

    <div class="header-text">
        <h1><?= htmlspecialchars($headerTitle, ENT_QUOTES, 'UTF-8') ?></h1>
        <p><?= htmlspecialchars($headerSubtitle, ENT_QUOTES, 'UTF-8') ?></p>
    </div>

    <div class="header-right">
        <div
            class="profile-pic has-avatar"
            title="Profile Picture"
            aria-label="Open your profile"
            data-profile-url="<?= htmlspecialchars($profileUrl, ENT_QUOTES, 'UTF-8') ?>"
            data-avatar-url="<?= htmlspecialchars($headerAvatarUrl, ENT_QUOTES, 'UTF-8') ?>"
            style="background-image:url('<?= htmlspecialchars($headerAvatarUrl, ENT_QUOTES, 'UTF-8') ?>'); background-size:cover; background-position:center; background-repeat:no-repeat;"
        ></div>
    </div>
</div>


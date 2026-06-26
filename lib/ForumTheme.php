<?php
declare(strict_types=1);

/**
 * Single source of truth for forum theme + display preferences.
 * Reads cookies written by forum_settings.php (preferences action).
 */
final class ForumTheme
{
    public const THEMES = ['aero', 'aqua', 'eco', 'miku', 'teto', 'neru', 'ussr'];
    public const DEFAULT_THEME = 'aero';

    /** Human-readable labels used by the settings page. */
    public const LABELS = [
        'aero' => '🌿 Frutiger Aero',
        'aqua' => '🌊 Frutiger Aqua',
        'eco'  => '🌳 Frutiger Eco',
        'miku' => '🎶 Hatsune Miku',
        'teto' => '🥖 Kasane Teto',
        'neru' => '🤳 Akita Neru',
        'ussr' => '☭ Communism',
    ];

    public static function current(): string
    {
        $cookie = (string) ($_COOKIE['forum_theme'] ?? '');
        return in_array($cookie, self::THEMES, true) ? $cookie : self::DEFAULT_THEME;
    }

    public static function isValid(string $candidate): bool
    {
        return in_array($candidate, self::THEMES, true);
    }

    public static function reduceMotion(): bool
    {
        return ((string) ($_COOKIE['forum_reduce_motion'] ?? '0')) === '1';
    }

    public static function compact(): bool
    {
        return ((string) ($_COOKIE['forum_compact'] ?? '0')) === '1';
    }

    /**
     * Returns the class names to add to <body> based on user preferences.
     */
    public static function bodyClasses(): string
    {
        $classes = [];
        if (self::reduceMotion()) {
            $classes[] = 'reduce-motion';
        }
        if (self::compact()) {
            $classes[] = 'compact';
        }
        return implode(' ', $classes);
    }

    private function __construct()
    {
    }
}


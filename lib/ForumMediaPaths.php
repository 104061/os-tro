<?php
declare(strict_types=1);

final class ForumMediaPaths
{
    private const UPLOAD_BASE_RELATIVE = 'media/uploads';
    private const DEFAULT_FORUM_AVATAR = 'media/images/Form/defaltProfile.png';

    public const TYPE_POST = 'posts';
    public const TYPE_AVATAR = 'users/avatars';
    public const TYPE_BANNER = 'users/banners';

    public static function ensureDirectories(): void
    {
        foreach ([self::TYPE_POST, self::TYPE_AVATAR, self::TYPE_BANNER] as $type) {
            $absoluteDir = self::absoluteDir($type);
            if (!is_dir($absoluteDir)) {
                mkdir($absoluteDir, 0755, true);
            }
        }
    }

    public static function absoluteDir(string $type): string
    {
        return self::projectRoot() . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, self::UPLOAD_BASE_RELATIVE . '/' . $type);
    }

    public static function storedPath(string $type, string $filename): string
    {
        return self::UPLOAD_BASE_RELATIVE . '/' . $type . '/' . ltrim($filename, '/');
    }

    public static function forumPagePathFromStored(string $storedPath): string
    {
        return '../../' . ltrim(str_replace('\\', '/', $storedPath), '/');
    }

    public static function normalizeStoredPathFromHtml(string $path): ?string
    {
        $normalized = str_replace('\\', '/', trim($path));

        if ($normalized === '') {
            return null;
        }

        if (strpos($normalized, '../../') === 0) {
            $normalized = substr($normalized, 6);
        }

        if (strpos($normalized, '/') === 0) {
            $normalized = ltrim($normalized, '/');
        }

        if (strpos($normalized, self::UPLOAD_BASE_RELATIVE . '/') !== 0) {
            return null;
        }

        return $normalized;
    }

    public static function forumHeaderAvatarUrl(?array $user): string
    {
        return self::forumAvatarUrlFromPath(is_array($user) ? ($user['avatar_path'] ?? null) : null);
    }

    public static function forumAvatarUrlFromPath(?string $avatarPath): string
    {
        $raw = trim((string) $avatarPath);
        if ($raw === '') {
            return '../../' . self::DEFAULT_FORUM_AVATAR;
        }

        if (strpos($raw, '../../') === 0) {
            return $raw;
        }

        $normalizedStored = self::normalizeStoredPathFromHtml($raw);
        if ($normalizedStored !== null) {
            return self::forumPagePathFromStored($normalizedStored);
        }

        return '../../' . self::DEFAULT_FORUM_AVATAR;
    }

    private static function projectRoot(): string
    {
        return dirname(__DIR__);
    }

    private function __construct()
    {
    }
}


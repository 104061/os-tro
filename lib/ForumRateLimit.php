<?php
declare(strict_types=1);

require_once __DIR__ . '/ForumAuth.php';

/**
 * Tiny session-based sliding-window rate limiter.
 *
 * This is good enough to stop a logged-in user from hammering a single endpoint
 * (spam comments, brute-forcing the search box, etc.). It does NOT protect
 * against distributed attacks from many sessions — that would need IP / DB
 * persistence.
 *
 * Usage:
 *   if (!ForumRateLimit::check('comment_post', 5, 60)) {
 *       $errors[] = 'Slow down, you can only post 5 comments per minute.';
 *   }
 */
final class ForumRateLimit
{
    /**
     * Records an action and returns true if the user is still within the limit.
     * Returns false (rejected) if they already exceeded $maxActions inside
     * the last $windowSeconds.
     */
    public static function check(string $scope, int $maxActions, int $windowSeconds): bool
    {
        ForumAuth::startSession();
        $key = self::sessionKey($scope);
        $now = time();
        $cutoff = $now - $windowSeconds;

        $bucket = $_SESSION[$key] ?? [];
        if (!is_array($bucket)) {
            $bucket = [];
        }

        $bucket = array_values(array_filter(
            $bucket,
            static fn($timestamp) => is_int($timestamp) && $timestamp > $cutoff
        ));

        if (count($bucket) >= $maxActions) {
            $_SESSION[$key] = $bucket;
            return false;
        }

        $bucket[] = $now;
        $_SESSION[$key] = $bucket;
        return true;
    }

    /** Returns seconds until the user is allowed to act again. 0 if already free. */
    public static function retryAfter(string $scope, int $windowSeconds): int
    {
        ForumAuth::startSession();
        $bucket = $_SESSION[self::sessionKey($scope)] ?? [];
        if (!is_array($bucket) || $bucket === []) {
            return 0;
        }

        $oldest = min(array_filter($bucket, 'is_int'));
        $retry = ($oldest + $windowSeconds) - time();
        return $retry > 0 ? $retry : 0;
    }

    private static function sessionKey(string $scope): string
    {
        $scope = preg_replace('/[^a-z0-9_]/i', '', $scope) ?: 'default';
        return 'forum_rl_' . strtolower($scope);
    }

    private function __construct()
    {
    }
}


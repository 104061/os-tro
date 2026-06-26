<?php
declare(strict_types=1);

/**
 * Friendly date/time formatting for forum content.
 * All values are parsed as the server local timezone (SQLite `datetime('now')`
 * stores UTC by default but PHP's strtotime() interprets them in the local TZ —
 * adjust your TZ in php.ini if you want a different behaviour).
 */
final class ForumDateTime
{
    /**
     * Returns "just now", "5m ago", "3h ago", "2d ago", "4w ago", or
     * an absolute date once it gets older than ~30 days.
     */
    public static function relative(?string $iso): string
    {
        $timestamp = self::parseTimestamp($iso);
        if ($timestamp === null) {
            return '';
        }

        $diff = time() - $timestamp;
        if ($diff < 0) {
            return self::human($iso);
        }
        if ($diff < 60) {
            return 'just now';
        }
        if ($diff < 3600) {
            $minutes = (int) floor($diff / 60);
            return $minutes . 'm ago';
        }
        if ($diff < 86400) {
            $hours = (int) floor($diff / 3600);
            return $hours . 'h ago';
        }
        if ($diff < 604800) {
            $days = (int) floor($diff / 86400);
            return $days . 'd ago';
        }
        if ($diff < 2592000) {
            $weeks = (int) floor($diff / 604800);
            return $weeks . 'w ago';
        }

        return self::human($iso);
    }

    /** e.g. "27 Jun 2026". */
    public static function human(?string $iso): string
    {
        $timestamp = self::parseTimestamp($iso);
        return $timestamp === null ? '' : date('j M Y', $timestamp);
    }

    /** Full ISO-ish string for use in `title=""` tooltips. */
    public static function tooltip(?string $iso): string
    {
        $timestamp = self::parseTimestamp($iso);
        return $timestamp === null ? '' : date('Y-m-d H:i', $timestamp);
    }

    private static function parseTimestamp(?string $iso): ?int
    {
        $raw = trim((string) $iso);
        if ($raw === '') {
            return null;
        }

        $timestamp = strtotime($raw);
        return $timestamp === false ? null : $timestamp;
    }

    private function __construct()
    {
    }
}


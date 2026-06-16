<?php
declare(strict_types=1);

final class ForumAuth
{
    private const SESSION_USER_ID_KEY = 'forum_user_id';

    public static function startSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public static function currentUser(\PDO $pdo): ?array
    {
        self::startSession();

        $userId = (int) ($_SESSION[self::SESSION_USER_ID_KEY] ?? 0);
        if ($userId <= 0) {
            return null;
        }

        $stmt = $pdo->prepare(
            'SELECT users.*, profiles.display_name, profiles.bio, profiles.avatar_path, profiles.banner_path, profiles.theme_json
             FROM users
             LEFT JOIN profiles ON profiles.user_id = users.id
             WHERE users.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $userId]);
        $user = $stmt->fetch();

        if ($user === false) {
            unset($_SESSION[self::SESSION_USER_ID_KEY]);
            return null;
        }

        return $user;
    }

    public static function currentUserId(): ?int
    {
        self::startSession();

        $userId = (int) ($_SESSION[self::SESSION_USER_ID_KEY] ?? 0);
        return $userId > 0 ? $userId : null;
    }

    public static function loginUser(int $userId): void
    {
        self::startSession();
        session_regenerate_id(true);
        $_SESSION[self::SESSION_USER_ID_KEY] = $userId;
    }

    public static function logoutUser(): void
    {
        self::startSession();
        unset($_SESSION[self::SESSION_USER_ID_KEY]);
    }

    public static function requireLogin(\PDO $pdo, string $redirectPath): array
    {
        $user = self::currentUser($pdo);
        if ($user === null) {
            header('Location: ' . $redirectPath);
            exit;
        }

        return $user;
    }

    private function __construct()
    {
    }
}


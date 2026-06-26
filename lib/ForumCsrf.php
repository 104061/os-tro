<?php
declare(strict_types=1);

require_once __DIR__ . '/ForumAuth.php';

/**
 * Scoped CSRF tokens stored in the PHP session.
 * Use one scope per logical form group (e.g. 'comment', 'post_create').
 *
 * Usage in a view:
 *   <form method="post">
 *     <?= ForumCsrf::field('comment') ?>
 *     ...
 *   </form>
 *
 * Usage in the action handler:
 *   if (!ForumCsrf::validate('comment', $_POST['csrf_token'] ?? null)) {
 *       http_response_code(400);
 *       exit('Invalid request token.');
 *   }
 */
final class ForumCsrf
{
    public const FIELD_NAME = 'csrf_token';

    public static function token(string $scope = 'default'): string
    {
        ForumAuth::startSession();
        $key = self::sessionKey($scope);

        if (!isset($_SESSION[$key]) || !is_string($_SESSION[$key]) || $_SESSION[$key] === '') {
            $_SESSION[$key] = bin2hex(random_bytes(32));
        }

        return $_SESSION[$key];
    }

    public static function validate(string $scope, ?string $providedToken): bool
    {
        ForumAuth::startSession();
        $key = self::sessionKey($scope);

        $expected = $_SESSION[$key] ?? null;
        if (!is_string($expected) || $expected === '' || !is_string($providedToken) || $providedToken === '') {
            return false;
        }

        return hash_equals($expected, $providedToken);
    }

    /**
     * Convenience helper that renders a hidden input ready to drop into a form.
     */
    public static function field(string $scope = 'default'): string
    {
        $token = self::token($scope);
        return '<input type="hidden" name="' . self::FIELD_NAME . '" value="'
            . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    private static function sessionKey(string $scope): string
    {
        $scope = preg_replace('/[^a-z0-9_]/i', '', $scope) ?: 'default';
        return 'forum_csrf_' . strtolower($scope);
    }

    private function __construct()
    {
    }
}


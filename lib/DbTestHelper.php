<?php
declare(strict_types=1);

final class DbTestHelper
{
    private static ?\PDO $pdo = null;
    private const TEST_DB_RELATIVE_PATH = '/../data/ostro_db_test.sqlite';
    private const DUMP_RELATIVE_PATH = '/../data/ostro_db_dump.sql';

    public static function getTestConnection(bool $reset = false): \PDO
    {
        if (self::$pdo !== null) {
            if ($reset) {
                self::resetTestDatabase();
            }
            return self::$pdo;
        }

        $dbFile = __DIR__ . self::TEST_DB_RELATIVE_PATH;
        $dbDir = dirname($dbFile);
        if (!is_dir($dbDir)) {
            mkdir($dbDir, 0775, true);
        }

        $dsn = 'sqlite:' . $dbFile;

        try {
            $pdo = new \PDO($dsn);
            $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
            $pdo->setAttribute(\PDO::ATTR_EMULATE_PREPARES, false);
            $pdo->exec('PRAGMA foreign_keys = ON;');
            $pdo->exec('PRAGMA journal_mode = WAL;');
            $pdo->exec('PRAGMA synchronous = NORMAL;');
            $pdo->exec('PRAGMA temp_store = MEMORY;');
            $pdo->exec('PRAGMA busy_timeout = 5000;');
            self::$pdo = $pdo;
            self::ensureSchemaInitialized($pdo, $dbFile);
        } catch (\PDOException $e) {
            throw new \RuntimeException('Failed to open test SQLite DB: ' . $e->getMessage(), 0, $e);
        }

        if ($reset) {
            self::resetTestDatabase();
        }

        return self::$pdo;
    }

    public static function resetTestDatabase(): void
    {
        $pdo = self::$pdo ?? self::getTestConnection();
        $pdo->exec('PRAGMA foreign_keys = OFF;');

        $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll();
        foreach ($tables as $table) {
            $pdo->exec('DELETE FROM ' . self::quoteIdentifier($table['name']));
        }

        $pdo->exec('DELETE FROM sqlite_sequence;');
        $pdo->exec('PRAGMA foreign_keys = ON;');
    }

    private static function quoteIdentifier(string $identifier): string
    {
        return '"' . str_replace('"', '""', $identifier) . '"';
    }

    public static function seedUser(array $overrides = []): array
    {
        $pdo = self::getTestConnection();

        $uid = $overrides['uid'] ?? bin2hex(random_bytes(8));
        $username = $overrides['username'] ?? ('user_' . bin2hex(random_bytes(4)));
        $email = $overrides['email'] ?? ($username . '@example.test');
        $password = $overrides['password'] ?? 'Test1234!';

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
            'INSERT INTO users (uid, username, password_hash, email) VALUES (:uid, :username, :password_hash, :email)'
        );
        $stmt->execute([
            ':uid' => $uid,
            ':username' => $username,
            ':password_hash' => $passwordHash,
            ':email' => $email,
        ]);

        return [
            'id' => (int) $pdo->lastInsertId(),
            'uid' => $uid,
            'username' => $username,
            'email' => $email,
            'password' => $password,
        ];
    }

    private static function ensureSchemaInitialized(\PDO $pdo, string $dbFile): void
    {
        if (!file_exists($dbFile) || filesize($dbFile) === 0) {
            self::initializeFromDump($pdo);
            return;
        }

        $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'");
        $row = $stmt->fetch();
        if ($row === false) {
            self::initializeFromDump($pdo);
        }
    }

    private static function initializeFromDump(\PDO $pdo): void
    {
        $dumpFile = __DIR__ . self::DUMP_RELATIVE_PATH;
        if (!file_exists($dumpFile)) {
            throw new \RuntimeException('SQLite dump file not found: ' . $dumpFile);
        }

        $sql = file_get_contents($dumpFile);
        if ($sql === false || trim($sql) === '') {
            throw new \RuntimeException('SQLite dump file is empty: ' . $dumpFile);
        }

        $pdo->exec($sql);
    }

    public static function closeConnection(): void
    {
        self::$pdo = null;
    }

    private function __construct() {}
    private function __clone() {}
}


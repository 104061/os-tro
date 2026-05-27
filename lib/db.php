<?php
declare(strict_types=1);

final class DB
{
    private static ?\PDO $pdo = null;

    public static function getConnection(): \PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $dbFile = realpath(__DIR__ . '/../data/ostro_db.sqlite');
        if ($dbFile === false || !file_exists($dbFile)) {
            throw new \RuntimeException('SQLite DB file not found: ' . __DIR__ . '/../data/ostro_db.sqlite');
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
        } catch (\PDOException $e) {
            throw new \RuntimeException('Failed to open SQLite DB: ' . $e->getMessage(), 0, $e);
        }

        return self::$pdo;
    }

    public static function closeConnection(): void
    {
        self::$pdo = null;
    }

    private function __construct() {}
    private function __clone() {}
}
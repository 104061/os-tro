<?php
declare(strict_types=1);

final class DB
{
    private static ?\PDO $pdo = null;
    private const DB_RELATIVE_PATH = '/../data/ostro_db.sqlite';
    private const DUMP_RELATIVE_PATH = '/../data/ostro_db_dump.sql';

    public static function getConnection(): \PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $dbFile = __DIR__ . self::DB_RELATIVE_PATH;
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
            self::ensureRuntimeSchema($pdo);
        } catch (\PDOException $e) {
            throw new \RuntimeException('Failed to open SQLite DB: ' . $e->getMessage(), 0, $e);
        }

        return self::$pdo;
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

    private static function ensureRuntimeSchema(\PDO $pdo): void
    {
        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS pending_registrations
(
    id                     INTEGER PRIMARY KEY AUTOINCREMENT,
    username               TEXT    NOT NULL UNIQUE,
    email                  TEXT    NOT NULL UNIQUE,
    password_hash          TEXT    NOT NULL,
    verification_code_hash TEXT    NOT NULL,
    attempts               INTEGER NOT NULL DEFAULT 0,
    code_expires_at        TEXT    NOT NULL,
    created_at             TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at             TEXT    NOT NULL DEFAULT (datetime('now'))
);

CREATE INDEX IF NOT EXISTS idx_pending_registrations_email ON pending_registrations (email);
CREATE INDEX IF NOT EXISTS idx_pending_registrations_expires ON pending_registrations (code_expires_at);
SQL);
    }


    public static function closeConnection(): void
    {
        self::$pdo = null;
    }
    private function __construct() {}
    private function __clone() {}
}
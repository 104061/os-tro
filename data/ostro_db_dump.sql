PRAGMA foreign_keys=ON;
BEGIN TRANSACTION;
CREATE TABLE IF NOT EXISTS users
(
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    uid           TEXT    NOT NULL UNIQUE,
    username      TEXT    NOT NULL UNIQUE,
    password_hash TEXT    NOT NULL,
    email         TEXT    NOT NULL UNIQUE,
    created_at    TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at    TEXT    NOT NULL DEFAULT (datetime('now'))
);
CREATE TABLE IF NOT EXISTS profiles
(
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id      INTEGER NOT NULL UNIQUE,
    display_name TEXT,
    bio          TEXT,
    avatar_path  TEXT,
    banner_path    TEXT,
    theme_json     TEXT,
    pinned_post_id INTEGER,
    created_at     TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at     TEXT    NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (pinned_post_id) REFERENCES forum_posts (id) ON DELETE SET NULL
);
CREATE TABLE IF NOT EXISTS profile_links
(
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER NOT NULL,
    label      TEXT    NOT NULL,
    url        TEXT    NOT NULL,
    sort_order INTEGER NOT NULL DEFAULT 0,
    created_at TEXT    NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS forum_posts
(
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id      INTEGER NOT NULL,
    title        TEXT    NOT NULL,
    body         TEXT    NOT NULL,
    is_published INTEGER NOT NULL DEFAULT 1,
    created_at   TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at   TEXT    NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS forum_announcements
(
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER NOT NULL,
    title      TEXT    NOT NULL,
    body       TEXT    NOT NULL,
    created_at TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at TEXT    NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS forum_post_media
(
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    post_id    INTEGER NOT NULL,
    media_path TEXT    NOT NULL,
    media_type TEXT    NOT NULL,
    mime_type  TEXT,
    size_bytes INTEGER,
    width      INTEGER,
    height     INTEGER,
    created_at TEXT    NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (post_id) REFERENCES forum_posts (id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS forum_comments
(
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    post_id    INTEGER NOT NULL,
    user_id    INTEGER NOT NULL,
    body       TEXT    NOT NULL,
    created_at TEXT    NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (post_id) REFERENCES forum_posts (id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS forum_comment_media
(
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    comment_id INTEGER NOT NULL,
    media_path TEXT    NOT NULL,
    media_type TEXT    NOT NULL,
    mime_type  TEXT,
    size_bytes INTEGER,
    width      INTEGER,
    height     INTEGER,
    created_at TEXT    NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (comment_id) REFERENCES forum_comments (id) ON DELETE CASCADE
);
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
CREATE TABLE IF NOT EXISTS form
(
    uid         TEXT NOT NULL,
    date        TEXT NOT NULL,
    title       TEXT NOT NULL,
    description INTEGER
);
CREATE INDEX IF NOT EXISTS idx_profiles_user_id ON profiles (user_id);
CREATE INDEX IF NOT EXISTS idx_profile_links_user_id ON profile_links (user_id);
CREATE INDEX IF NOT EXISTS idx_forum_posts_user_id ON forum_posts (user_id);
CREATE INDEX IF NOT EXISTS idx_forum_announcements_user_id ON forum_announcements (user_id);
CREATE INDEX IF NOT EXISTS idx_forum_comments_post_id ON forum_comments (post_id);
CREATE INDEX IF NOT EXISTS idx_forum_comments_user_id ON forum_comments (user_id);
CREATE INDEX IF NOT EXISTS idx_forum_post_media_post_id ON forum_post_media (post_id);
CREATE INDEX IF NOT EXISTS idx_forum_comment_media_comment_id ON forum_comment_media (comment_id);
CREATE INDEX IF NOT EXISTS idx_pending_registrations_email ON pending_registrations (email);
CREATE INDEX IF NOT EXISTS idx_pending_registrations_expires ON pending_registrations (code_expires_at);
COMMIT;

PRAGMA foreign_keys=OFF;
BEGIN TRANSACTION;
CREATE TABLE IF NOT EXISTS "users"
(
    id            integer not null
        constraint users_pk
            primary key autoincrement,
    uid           TEXT    not null
        constraint users_uid
            unique,
    username      TEXT    not null,
    password_hash TEXT    not null,
    email         TEXT    not null
);
CREATE TABLE IF NOT EXISTS "form"
(
    uid         TEXT not null,
    date        TEXT not null,
    title       TEXT not null,
    description integer
);
DELETE FROM sqlite_sequence;
INSERT INTO sqlite_sequence VALUES('users',5);
COMMIT;

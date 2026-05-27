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
INSERT INTO users VALUES(6,'d39eb188660205d2','natna','$2y$12$25iiXby7Nh/qvzlGTEX2eOYh7RGoZ468GOCQ3U2TI5XWM2tDiyBsS','104061@glr.nl');
CREATE TABLE IF NOT EXISTS "form"
(
    uid         TEXT not null,
    date        TEXT not null,
    title       TEXT not null,
    description integer
);
DELETE FROM sqlite_sequence;
INSERT INTO sqlite_sequence VALUES('users',6);
COMMIT;

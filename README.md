# os-tro

# make dump of db
- macOS/Linux:
  - sqlite3 data/ostro_db.sqlite .dump > data/ostro_db_dump.sql
  - gzip -f data/ostro_db_dump.sql
- Windows (PowerShell):
  - sqlite3 data\ostro_db.sqlite .dump > data\ostro_db_dump.sql

# code for db dump recreate
- macOS/Linux:
  - rm -f data/ostro_db.sqlite
  - sqlite3 data/ostro_db.sqlite < data/ostro_db_dump.sql
- Windows (PowerShell):
  - Remove-Item -Force .\data\ostro_db.sqlite
  - Get-Content data\ostro_db_dump.sql | sqlite3 data\ostro_db.sqlite



#
OSTRO / FORUM IMPORTANT FEATURES

1) Database
- The app uses SQLite: `data/ostro_db.sqlite`.
- If the DB file is missing or empty, it is initialized from `data/ostro_db_dump.sql`.
- Runtime schema also creates `pending_registrations` for email verification.
- Main tables used by the forum:
  - `users`: login data and account identity.
  - `profiles`: avatar, banner, bio, theme, pinned post, display name.
  - `forum_posts`: post content.
  - `forum_post_media`: images attached to posts.
  - `forum_comments`: comments on posts.
  - `forum_comment_media`: comment media.
  - `pending_registrations`: accounts waiting for verification.

2) Image storage
- Uploaded images are stored as files on disk, not directly inside the database.
- Post images are saved in `media/uploads/posts`.
- Profile avatars are saved in `media/uploads/users/avatars`.
- Profile banners are saved in `media/uploads/users/banners`.
- The database stores the relative path, for example:
  - `media/uploads/posts/123_xxx.png`
  - `media/uploads/users/avatars/123_xxx.jpg`
- Posts:
  - `forum_image_upload.php` saves the file and returns the stored path.
  - `forum_post_create.php` scans the HTML body for `<img src="...">`.
  - Each valid post image path is inserted into `forum_post_media.media_path`.
- Profiles:
  - `forum_profile.php` handles avatar/banner uploads.
  - The saved path is written into `profiles.avatar_path` or `profiles.banner_path`.
- When rendering, helper functions convert stored paths into web paths like `../../media/uploads/...`.
- If no avatar exists, the default image `media/images/Form/defaltProfile.png` is used.

3) Mail / verification code flow
- Registration is two-step:
  1. User submits username, email, and password.
  2. The system sends a 6-digit verification code by email.
- The code is generated with `random_int(0, 999999)` and stored as a password hash in `pending_registrations.verification_code_hash`.
- The code expires after 15 minutes.
- The email is sent with PHP `mail()`.
- If mail sending fails, the pending registration is rolled back.
- After a correct code is entered, the user is created in `users` and `profiles`, then logged in.
- A maximum of 5 failed verification attempts is enforced.

4) Cookies and sessions
- Login sessions use a custom session cookie name: `OSTRO_FORUM_SESSID`.
- Session cookies are hardened:
  - cookies only, no URL session IDs
  - `HttpOnly`
  - `SameSite=Lax`
  - `Secure` when HTTPS is detected
- When a user logs in, the session ID is regenerated.
- When a user logs out, the session is cleared and the cookie is expired.
- CSRF tokens for registration, login, and settings are stored in the PHP session.

5) Preference cookies
- The forum stores some user preferences in cookies:
  - `forum_theme`
  - `forum_reduce_motion`
  - `forum_compact`
- These are saved for 1 year with `SameSite=Lax`.
- `forum_theme` controls the theme on page load.
- `forum_reduce_motion` and `forum_compact` control UI preferences in settings.
- Theme options are limited to:
  - `aero`, `aqua`, `eco`, `miku`, `teto`, `neru`, `ussr`

6) Browser storage / cache
- There is no server-side cache layer.
- The app uses browser storage instead:
  - `sessionStorage` in `pages/javascript/jessley-cache-state.js`
  - `localStorage` in the forum settings/account/profile scripts
- `jessley-cache-state.js` stores:
  - last section shown
  - last macOS note opened
  - last active Windows 7 window
  - last active Windows 10 window
- It restores UI state after page load so the desktop/forum layout reopens where the user left off.
- `forum_settings.js` and `forum_account_creation.js` use `localStorage` to remember theme consent and selected theme.
- `forum_profile_editor.js` uses `localStorage` to remember edit/view mode.

7) Profile data
- Profile data is stored in `profiles`.
- `avatar_path` and `banner_path` store relative media paths.
- `bio` stores the profile bio.
- `theme_json` stores profile color settings as JSON.
- `pinned_post_id` stores the user’s pinned post.
- Profile edits are only allowed for the logged-in owner.

8) Post rendering and security
- Post bodies are sanitized before display.
- Allowed HTML tags are limited.
- Image URLs in post content are normalized before rendering.
- External links are constrained to safe schemes.
- Uploaded files are checked by MIME type and file size before saving.

9) Main helper classes
- `lib/DB.php`
  - opens the SQLite connection
  - initializes schema from dump when needed
- `lib/ForumAuth.php`
  - starts sessions
  - gets current user
  - logs in/out
  - enforces login redirects
- `lib/ForumMediaPaths.php`
  - creates upload folders
  - converts stored paths to web paths
  - returns default avatar paths
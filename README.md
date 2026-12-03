# JournalKit

Repository: [github.com/ryo-stc/journalkit-5cs045-task2-2025-26](https://github.com/ryo-stc/journalkit-5cs045-task2-2025-26)

JournalKit is a small reference website for double-entry journal entries. Each entry (a "transaction type") explains one common business transaction, such as a credit sale with VAT (GST), and shows which accounts are debited and credited. Visitors can browse and search reviewed entries. Logged-in users manage the entries. An editor adds drafts, and an admin approves them.

## Requirements

- PHP 8.2 or later (developed on PHP 8.2.14) with the `mysqli` extension
- MySQL with InnoDB (utf8mb4)
- Apache with the document root set to the `public/` folder of this project
- Composer (to install Twig)
- Developed and tested on Windows with MAMP (Apache 2.4, PHP 8.2.14, MySQL). Any Apache, PHP and MySQL stack that meets the versions above should work (for example XAMPP, WAMP or a Linux LAMP server).

## Setup

1. Get the code: clone the repository or unzip the submitted zip file.
2. In the project folder, run `composer install` in a terminal. This installs Twig into `vendor/`, which is not stored in Git.
3. Copy `config/config.sample.php` to `config/config.php` (Windows: `copy config\config.sample.php config\config.php`; Linux or macOS: `cp config/config.sample.php config/config.php`) and fill in your own values:
   - `db_host`: the database server, usually `localhost`
   - `db_name`: the database name, `journalkit` (the name that `schema.sql` creates)
   - `db_user`: your MySQL user name
   - `db_pass`: your MySQL password
   - `base_path`: leave empty (`''`) when the site is served from the root of the web server, as when the document root is `public/`
4. Create the database by importing these files in this order (phpMyAdmin Import tab, or the `mysql` command line):
   1. `database/schema.sql` creates the `journalkit` database and its tables.
   2. `database/seed.sql` adds the categories, accounts and the two users.
   3. `database/sample_data.sql` (optional) adds 8 example entries.

   **Warning:** `schema.sql` drops and recreates every table. Never run it on a database that holds data you want to keep.
5. Set the passwords for the two users. `seed.sql` only contains placeholders, so nobody can log in yet.
   1. Create a hash for each password:
      `php -r "echo password_hash('your-password-here', PASSWORD_DEFAULT), PHP_EOL;"`
   2. Save it for each user, for example:
      `UPDATE user SET password_hash = 'PASTE-THE-HASH' WHERE username = 'admin';`
      and the same for `editor`.
6. Point the Apache document root to `public/` and open the site in a browser (for example `http://localhost/`).

## Users and roles

| Role | What the user can do |
|---|---|
| Visitor (not logged in) | Browse and search entries that are marked reviewed. |
| `editor` | Log in, add new entries (always saved as drafts), and edit entries that are still drafts. Cannot approve or delete. |
| `admin` | Everything an editor can do. Also edits any entry, approves a draft by saving it as reviewed, and deletes entries. |

The navigation bar shows a badge with the letter of the logged-in role (A or E). Permissions are enforced in PHP.

## Features

- Create, read, update and delete entries (database CRUD) with a draft and reviewed status
- Search by keyword, category and VAT (GST), with live results while typing (Ajax with `fetch`)
- Twig templates with a base layout, partials and autoescaping
- User roles with admin approval of drafts created by editor
- Security:
  - Input filtering: forms are checked in PHP (type and length checks, allowed-value lists, slug pattern, at least one debit and one credit), mainly in `public/admin/create.php` and `edit.php`. The slug in `public/type.php` is checked against the same pattern.
  - Output escaping: Twig autoescape html is set in src/bootstrap.php, and raw is never used.
  - SQL injection: every query in src/database.php uses ? placeholders.
  - Sessions and cookies: set in src/bootstrap.php (HttpOnly, SameSite Lax), and a new session id at login.
  - Form spam: captcha and a hidden field in public/login.php.
  - Passwords: `password_hash()` and `password_verify()`.
  - CSRF: token on the login form (`src/auth.php`, `public/login.php`).
  - Browser protections: security headers and a Content Security Policy in src/bootstrap.php.

## Project structure

| Folder | Contents |
|---|---|
| `config/` | `config.sample.php` (copy to `config.php`) |
| `database/` | `schema.sql`, `seed.sql`, `sample_data.sql` |
| `docs/` | `test-log.md` (manual and script test results) |
| `public/` | Pages the browser opens, plus `css/` and `js/`. This is the web root. |
| `src/` | `bootstrap.php` (setup for every page), `database.php` (all SQL), `auth.php` (login and role checks) |
| `templates/` | Twig templates |
| `tests/` | `database_test.php` |

## Tests

- Run the database tests from the project folder: `php tests/database_test.php`. It uses the database from `config/config.php` and creates and removes its own test rows (slugs starting with `zz-test`). So, run it only on a development database.
- All manual and script test results are recorded in `docs/test-log.md`.

## Security testing

The site was scanned with OWASP ZAP (automated scan on localhost) before and after the fixes. The two HTML reports are submitted separately and are not in the repository.

# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project overview

TeeTimeBuddy is a plain-PHP web app for coordinating golf tee-time flights at a club (Golfclub Hösel e.V.): members register, post tee-time announcements (`Ankündigungen`), and join others' flights (`Teilnahmen`). It originated as a teaching project (course "WEBP2"), built incrementally day-by-day — `README.md` is that original day-by-day course journal (Tag 1–10) and is now historical, not a setup guide. The learning phase is complete; the project is now in its **pilot phase** at the club (real users, real deployment on the production server via `deploy.py`). `PROGRESS.md` is the live changelog going forward (append new entries there, newest on top) — treat it, not `README.md`, as the current source of truth for what has changed recently.

There is no framework, no Composer/npm, and no build step — plain PHP 8, PDO/MySQL, Bootstrap CSS, run directly under Apache (XAMPP).

## Running the app

- Requires XAMPP with Apache and MySQL running, project checked out under `htdocs/TeeTimeBuddy`.
- DB credentials and app settings live in `config.php` (gitignored-equivalent for prod, but currently committed with local XAMPP defaults: `root`/no password, db `teetimebuddy`). `config_remote.php` is the server-side counterpart and is excluded from deployment.
- `BASE_URL` in `config.php` is computed at runtime from `DOCUMENT_ROOT`, so links work whether the app sits at the webroot or a subfolder (important for `admin/`).
- To (re)build the database locally: import `db/schema_v1_5.sql` (latest schema; older `schema_v1.3.sql`/`schema_v1.4.sql` and `alter_v1.5.sql` are historical/incremental) via phpMyAdmin or `mysql -u root -p < db/schema_v1_5.sql`.
- To seed test data locally: open `seed/index.php` in the browser. It calls `seed_datenbank()` from `seed/seed.php`, which **drops and rebuilds the schema** (`SEED_SCHEMA_DATEI`) then populates it from `seed/data.json`. Seed parameters (`SEED_ANZAHL_MITGLIEDER`, `SEED_PASSWORT`, etc.) are constants in `config.php`. Only ever run this against the local dev database — never against the pilot/production database, which now holds real club members' data.
- App entry point: `http://localhost/TeeTimeBuddy/`.

## Tests

There is no automated test framework (no PHPUnit, no test runner). `tests/TeeTimeBuddy_TestCases*.md` is a manual test-case catalog (`TC-<AREA>-<NN>` format, e.g. `TC-REG-01`) covering functional and security scenarios, annotated with priority and automatability (🤖/⚙️/👥/🔍). `TestsAndChecks/TAG*-CHECKLIST.md` are per-day course completion checklists. Treat both as documentation to consult/extend, not as something to execute.

## Deployment

`deploy.py` pushes the app to the production server over SFTP (via `paramiko`), reading credentials from `.env` (see `.env.example`; `.env` is gitignored and must never be committed). Run `python3 deploy.py --dry-run` first to preview. It excludes dev-only material from the upload: `config.php`/`config_remote.php` (server keeps its own), `db/`, `docs/`, `archive/`, `practice/`, `seed/`, `Prompts/`, `TestsAndChecks/`, `.git`, and a few stray/WIP asset paths — check the `EXCLUDE` set in `deploy.py` before assuming a file will reach prod.

## Architecture

**Bootstrap chain** — every page starts with `require_once 'init.php'`, which pulls in `config.php` → `db/db.php` (creates the shared `$pdo` PDO connection, exceptions on error, assoc fetch mode) → `functions.php`, then calls `session_start()`. `session_start()` must only happen here — don't add it elsewhere.

**Access control** (`functions.php`):
- `nurEingeloggt()` — redirects to `login.php` unless `$_SESSION['mitglied_id']` is set. Called at the top of any page requiring login.
- `nurMitBerechtigung($berechtigung, $rueckfall = '')` — calls `nurEingeloggt()` first, then checks the member's permission set. Permissions live in `mitglieder.berechtigungen`, a MySQL `SET('join','post','seed','admin')` column; check in PHP with `in_array($perm, explode(',', $_SESSION['berechtigungen']))`, in SQL with `FIND_IN_SET()`. `admin` is a wildcard that satisfies any permission check.
- `h($str)` — shorthand for `htmlspecialchars($str, ENT_QUOTES, 'UTF-8')`. Always escape output through `h()`, never emit raw superglobal-derived strings into HTML.

**Data access**: raw PDO throughout (no ORM/query builder). Always use prepared statements with named parameters (`:name`) — never interpolate user input into SQL. `$pdo` is available globally once `init.php` has run.

**Schema** (`db/schema_v1_5.sql`): `golfclubs` → `plaetze` (courses, FK to club) → `mitglieder` (members, FK to club) → `ankuendigungen` (tee-time posts, FK to member as `ersteller_id` and to `plaetze`) → `teilnahmen` (join table: member joins an announcement, unique on `(ankuendigung_id, mitglied_id)`). Records are archived via status enums (`ankuendigungen.status = 'archiviert'`, `teilnahmen.status = 'abgesagt'`) rather than hard-deleted.

**Page pattern**: top-level `*.php` files in the repo root are full request handlers — `require init.php`, permission check, form/query handling (POST-Redirect-GET after mutations, sticky form values + inline errors on validation failure), then `require`s of `partials/navbar.php`, `partials/flash.php`, page body, `partials/footer.php`. Some pages implement multiple views behind a single script via a `$view`/`?view=` query param and array indexing (e.g. `angebote.php` handles list/table/card/detail views and a `?id=` direct-link jump, all sourced from one filtered query).

**`partials/`**: shared view fragments included via `require`/`require_once` (navbar, footer, flash messages, and reusable detail views like `mitglied_detail.php`, `club_detail.php`, `angebote_detail.php` that take input via local variables such as `$md`/`$club`/`$back_url` set by the includer before the `require`).

**`admin/`**: separate admin area, gated by the `admin` permission, with its own `admin/partials/navbar.php`. Mutations here (permission changes, admin cancellations, club CRUD) go through the same `$pdo` prepared-statement pattern as the rest of the app.

**`practice/`**: standalone teaching demo scripts (SQL injection variants, XSS variants, upload handling stages) showing insecure vs. `_sicher` (secure) implementations side by side. Not part of the live app's request flow — don't wire these into production pages.

**Uploads** (`uploads/`): profile pictures and club logos. Validate uploads by reading the real MIME type with `finfo_file()` — never trust `$_FILES['...']['type']`, which comes from the client. `uploads/.htaccess` sets `php_flag engine off` so an uploaded `.php` file can't execute; keep this in place whenever touching the uploads directory.

**Docs** (`docs/`): `TeeTimeBuddy_Spezifikation_v2_4.md` is the authoritative feature/page specification; `Datenbankarchitektur_v1_5.docx` documents schema design decisions. `archive/` holds superseded spec versions (v2.0–v2.3) for history only — don't treat them as current.

## Established security conventions

Follow these patterns already in place throughout the codebase:
- Escape all output with `h()`.
- Prepared statements with named parameters for all queries touching user input.
- `password_hash()` / `password_verify()` for credentials; `session_regenerate_id(true)` on successful login.
- Vague/neutral error messages for auth-adjacent failures (e.g. don't reveal whether an email is already registered).
- POST-Redirect-GET after state-changing form submissions, with flash messages (`partials/flash.php`, `$_SESSION['meldung']`/`meldung_typ`) shown after redirect.

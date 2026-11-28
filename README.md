# Practice Portfolio (HTML, JavaScript & PHP)

A searchable portfolio of web practice exercises and mini-projects in HTML, JavaScript, and PHP/MySQL.

[English](README.md) | [ภาษาไทย](README_TH.md) · [Live Demo (InfinityFree)](http://practice-portfolio.infinityfreeapp.com/) · [Repository (GitHub)](https://github.com/OkayOkay101/practice-portfolio-repo)

![Portfolio overview](docs/images/portfolio-overview.png)
![Portfolio project filters](docs/images/portfolio-projects.png)
![Portfolio exercise gallery](docs/images/portfolio-gallery.png)

## Requirements

- **Local preview:** PHP CLI (`php` available in `PATH`)
- **Web hosting:** Apache with `.htaccess` support, PHP, and MySQL (tested on InfinityFree)

## Run locally

Double-click `start-portfolio.bat` (Windows), or run the built-in PHP router from the repository root:

```bash
php -S 127.0.0.1:8765 portfolio-router.php
```

Open [http://127.0.0.1:8765/index.html](http://127.0.0.1:8765/index.html) to browse projects with the injected Code & Explanation panel.

## Deploy to InfinityFree

1. Upload the project files into `htdocs/` on your host (skip `.git` and local backup files).
2. Import the SQL schemas via phpMyAdmin: `web101/catbreeds.sql` and `htdocs/practicephp/myweb/users_table.sql`.
3. For Project101, run `htdocs/Project101/phpwebsite/migrate_emp_pass.sql` once on the live database. Existing MD5 passwords keep working and are upgraded at each employee's next login.
4. Replace the placeholder secrets (see [Configuration](#configuration)).
5. To allow edits, create the admin config on the server (see [Admin editing](#admin-editing)). Without it, the site is read-only.

## Configuration

- **Placeholder secrets:** Some files hold the literal placeholder `your_secret_here` (database password) or `YOUR_API_TOKEN` (API token). Replace them in each file you deploy. The tracked code does not read these values from environment variables.
- **Web access control:** `.htaccess` sets `Options -Indexes`, security headers, and denies web access to dotfiles, `portfolio-router.php`, `admin.config*.php`, `*_test.php`, and files ending in `.sql`, `.bat`, `.md`, `.log`, `.env`, `.gitignore`, `.bak`, or `.swp`.

### Admin editing

Add, edit, and delete pages are protected by `_security/guard.php` (see [ADR-0003](docs/adr/0003-shared-admin-guard-and-csrf.md)).

1. Copy `_security/admin.config.example.php` to `_security/admin.config.php`. Git ignores this file, and `.htaccess` blocks it from the web.
2. Create a password hash: `php -r "echo password_hash('your-password', PASSWORD_DEFAULT), PHP_EOL;"`
3. Set `user` and paste the hash into `pass_hash` in `admin.config.php`.

Without `admin.config.php`, every write page returns 403. Project101 has its own employee login: employees with `emp_level` = `a` can edit any record, and other employees can edit only their own.

## Verification

- **PHP syntax:** Run `php -l <file>` on each modified PHP file.
- **Static tests (no server needed):** Run from the repository root:

  ```bash
  php _security/tests/guard_test.php
  php _security/tests/forms_test.php
  php _security/tests/high_test.php
  php _security/tests/missing_work_test.php
  ```

- **Integration tests (server needed):** Start a server from the repository root, then run the two tests in a second terminal:

  ```bash
  php -S 127.0.0.1:8080 -t .
  php _security/tests/endpoints_test.php
  php _security/tests/flow_test.php
  ```

  `flow_test.php` creates a temporary `admin.config.php` and deletes it when it exits. It stops if that file already exists.

- **Live host checks:** On [http://practice-portfolio.infinityfreeapp.com/](http://practice-portfolio.infinityfreeapp.com/), `/` should return `200 OK`. `/README.md`, `/STATE.md`, and `/web101/catbreeds.sql` should return `403 Forbidden`.

## Project layout

| Path | Purpose |
|---|---|
| `index.html`, `practice-portfolio.html` | Portfolio dashboard for searching and filtering exercises |
| `portfolio-router.php`, `start-portfolio.bat` | Local PHP router and Windows launcher (`127.0.0.1:8765`) |
| `.htaccess` | Apache access rules and security response headers |
| `_security/` | Shared admin guard, CSRF checks, and test scripts |
| `htdocs/`, `web101/`, `Cat-main/` | Practice exercises, PHP/MySQL apps, and SQL schemas |
| `docs/` | Architecture Decision Records (ADRs) and screenshots |
| [docs/adr/README.md](docs/adr/README.md) | ADR index |

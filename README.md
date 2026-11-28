# Practice Portfolio (HTML, JavaScript & PHP)

A searchable portfolio of 314 tracked web exercises and mini-projects in HTML, JavaScript, and PHP/MySQL.

[ภาษาไทย](README_TH.md) · [Live Demo (InfinityFree)](http://practice-portfolio.infinityfreeapp.com/) · [Repository (GitHub)](https://github.com/OkayOkay101/practice-portfolio-repo)

![Portfolio overview](docs/images/portfolio-overview.png)
![Portfolio project filters](docs/images/portfolio-projects.png)
![Portfolio exercise gallery](docs/images/portfolio-gallery.png)

## Requirements

- **Local preview:** PHP CLI (`php` in `PATH` or `e:\Files\htdocs\php\php.exe`)
- **Web hosting:** Apache with `.htaccess` support, PHP, and MySQL (verified on InfinityFree)

## Run locally

Double-click `start-portfolio.bat`, or run the built-in PHP router from the repository root:

```bash
php -S 127.0.0.1:8765 portfolio-router.php
```

Open [http://127.0.0.1:8765/index.html](http://127.0.0.1:8765/index.html) to browse projects with the injected Code & Explanation panel.

## Deploy to InfinityFree

1. Upload the project files into `htdocs/` on your host (skip `.git` and local backup files).
2. Import the SQL schemas (`web101/catbreeds.sql`, `htdocs/practicephp/myweb/users_table.sql`) via phpMyAdmin.
3. Replace placeholder secrets (`your_secret_here`, `YOUR_API_TOKEN`) or set `getenv(...)` values for your host environment.

## Configuration

- **Secrets & tokens:** Database passwords and API tokens default to `'your_secret_here'` or `'YOUR_API_TOKEN'` unless set via `getenv(...)`.
- **Web access control:** `.htaccess` sets `Options -Indexes`, security headers, and `Require all denied` for dotfiles, `portfolio-router.php`, and `.sql`, `.bat`, `.md`, `.log`, `.env`, `.gitignore`, `.bak`, `.swp` files.

## Verification

- **PHP syntax:** Run `php -l <file>` on modified PHP files (no automated test suite is configured).
- **Live host checks:** Verify `/` returns `200 OK` while `/README.md`, `/STATE.md`, and `/web101/catbreeds.sql` return `403 Forbidden` on [http://practice-portfolio.infinityfreeapp.com/](http://practice-portfolio.infinityfreeapp.com/).

## Project layout

| Path | Purpose |
|---|---|
| `index.html`, `practice-portfolio.html` | Portfolio dashboard for searching and filtering exercises |
| `portfolio-router.php`, `start-portfolio.bat` | Local PHP server router and Windows launcher (`127.0.0.1:8765`) |
| `.htaccess` | Apache directory protection and security response headers |
| `htdocs/`, `web101/`, `Cat-main/` | Practice exercises, PHP/MySQL apps, and SQL schemas |
| [docs/adr/README.md](docs/adr/README.md) | Architecture Decision Records (ADRs) |

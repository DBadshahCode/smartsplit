# CodeIgniter 4 – Production Deployment Guide

This document contains the commands and procedures required to prepare, validate, and deploy a CodeIgniter 4 application to a production environment.

## 1. Navigate to Project Directory

Open Command Prompt and navigate to the project directory.

```cmd
cd /d D:\Projects\git-projects\smartsplit
```

## 2. Pre-Deployment Validation

Run these commands before preparing the production build.

### Validate Composer Configuration

```bash
composer validate --strict
```

Checks `composer.json` and `composer.lock` for configuration issues.

### Check PHP Version

```bash
php -v
```

### Check Composer Version

```bash
composer --version
```

### Check CodeIgniter Environment

```bash
php spark env
```

### Verify Available Routes

```bash
php spark routes
```

Displays the application's registered routes.

### Run Unit Tests (Before `--no-dev`)

```powershell
vendor\bin\phpunit --no-coverage tests/unit/ExpenseCalculatorServiceTest.php
```

Run tests before installing `--no-dev` dependencies or running `php spark optimize`, because both remove development packages like PHPUnit.

## 3. Install Production Dependencies

Install only the dependencies required for production.

```bash
composer install --no-dev --prefer-dist --optimize-autoloader
```

This:

- Excludes development dependencies.
- Uses distribution packages where available.
- Optimizes Composer's autoloader.

*(Note: After deploying from your local machine, run `composer install` again if you want PHPUnit and dev tools back locally.)*

## 4. Configure Production Environment

Make sure the `.env` file exists on the server and contains the correct production configuration:

```ini
CI_ENVIRONMENT = production

app.baseURL = 'https://your-domain.example/'
app.indexPage = ''

database.default.hostname = your_db_host
database.default.database = your_db_name
database.default.username = your_db_user
database.default.password = your_db_password
database.default.DBDriver = MySQLi
database.default.port = 3306

# Generate with: php spark key:generate (optional but recommended)
# encryption.key =

# Temporary secret for shared-hosting web migrations (remove after running!)
MIGRATION_KEY = your-long-random-secret
```

**Important:**

- Never commit `.env` or production credentials to GitHub.
- Do not overwrite the server `.env` with your local development `.env`.

## 5. Database Migration

Before running migrations, take a database backup.

### Option A — CLI (Local / VPS with SSH)

Check migration status:

```bash
php spark migrate:status
```

Run pending migrations:

```bash
php spark migrate
```

### Option B — Shared Hosting / InfinityFree (No CLI)

Set `MIGRATION_KEY` in the server `.env`, then visit one of these URLs in your browser:

- Migrations only: `https://your-domain.example/migrate-only/<MIGRATION_KEY>`
- Migrations + initial seeders: `https://your-domain.example/migrate/<MIGRATION_KEY>`
- Seeders only: `https://your-domain.example/seed-only/<MIGRATION_KEY>`

**Important:**

- Run migrations only when the deployment includes database schema changes.
- **Remove or blank out `MIGRATION_KEY` from `.env` immediately after migrating.**
- Without `MIGRATION_KEY` set, all three routes return `403 Unauthorized`.

## 6. Frontend Cache Busting

Whenever `public/assets/css/app.css` or `public/assets/js/*.js` changes, bump the `?v=` query parameter in `app/Views/layout/main.php` so returning users receive the latest Light/Dark Mode styles instead of a cached copy.

## 7. Clear Application Cache

```bash
php spark cache:clear
```

Clears the existing application cache.

## 8. Optimize CodeIgniter for Production

```bash
php spark optimize
```

This command performs the following optimizations:

- Disables dev packages.
- Enables configuration caching.
- Enables FileLocator caching.

**Notes:**

- Do not use `php spark optimize` when running the application in Worker Mode.
- If you change `.env` after optimizing, clear and rebuild caches with `php spark cache:clear && php spark optimize`.

## 9. Post-Deployment Verification

Run the following commands to verify the application (when CLI access is available):

### Verify Production Environment

```bash
php spark env
```

Expected environment:

```text
production
```

### Verify Registered Routes

```bash
php spark routes
```

### Verify Database Migration Status

```bash
php spark migrate:status
```

### Verify Application Commands

```bash
php spark
```

Review the available commands and check for any initialization errors.

## 10. Production Deployment Checklist

Before considering deployment complete, verify the following:

- [ ] Composer configuration validated successfully (`composer validate --strict`).
- [ ] Unit tests passed before switching to `--no-dev`.
- [ ] Production dependencies installed (`--no-dev --prefer-dist --optimize-autoloader`).
- [ ] Server `.env` configured with `CI_ENVIRONMENT = production`, `app.baseURL`, and live DB credentials.
- [ ] Database backup completed before any migrations.
- [ ] Pending database migrations executed (CLI or `/migrate-only/<MIGRATION_KEY>`), if applicable.
- [ ] `MIGRATION_KEY` removed or blanked out from server `.env` after migrating.
- [ ] `?v=` cache-busting query string bumped if `app.css` or JS files changed.
- [ ] Application cache cleared (`php spark cache:clear`).
- [ ] CodeIgniter optimization completed (`php spark optimize`), if CLI is available.
- [ ] `writable/` subdirectories (`cache`, `logs`, `session`, `uploads`) are writable by the web server.
- [ ] Application tested in a browser (Light Mode & Dark Mode).
- [ ] Login, logout, password recovery, and CSRF-protected forms/AJAX actions tested.
- [ ] Expense add/edit/delete, Final Distribution generation, Excel export, and WhatsApp share tested.
- [ ] `writable/logs/` checked for any runtime errors.

## 11. Quick Production Deployment Commands (Local Prep / VPS)

```cmd
cd /d D:\Projects\git-projects\smartsplit

composer validate --strict

vendor\bin\phpunit --no-coverage tests/unit/ExpenseCalculatorServiceTest.php

composer install --no-dev --prefer-dist --optimize-autoloader

php spark env

php spark migrate:status

rem Run only if there are pending migrations:
rem php spark migrate

php spark cache:clear

php spark optimize

php spark routes
```

*(For InfinityFree upload: upload your updated files excluding local `.env`, run `/migrate-only/<MIGRATION_KEY>` only if schema changed, remove `MIGRATION_KEY` from `.env`, and verify in browser.)*

---

**Deployment Status:** Production Ready — only after all validation and verification steps have passed.

# Shared Hosting & MySQL Deployment Guide (cPanel / Hostinger / DirectAdmin)

This guide outlines how to deploy **Pathology SaaS** on standard shared hosting using **PHP 8.2+**, **MySQL / MariaDB**, and **Cloudflare R2** (no Docker or Redis required).

---

## 1. Server Requirements

Ensure your hosting account provides:

- **PHP 8.2 or higher** (8.2 / 8.3 / 8.4 / 8.5)
- **Required PHP Extensions:** `pdo_mysql`, `mbstring`, `openssl`, `bcmath`, `ctype`, `fileinfo`, `gd`, `json`, `tokenizer`, `xml`, `zip`, `curl`, `intl`
- **Database:** MySQL 5.7+ / 8.0+ or MariaDB 10.4+
- **Object Storage:** Cloudflare R2 bucket credentials (for ticket attachments, PDFs, and backups)

---

## 2. Database Setup (cPanel -> MySQL Databases)

1. Open **MySQL Databases** (or **Databases** in Hostinger hPanel).
2. Create a new database (e.g., `cpaneluser_pathology`).
3. Create a MySQL user with a strong password.
4. Add the user to the database and grant **ALL PRIVILEGES**.

---

## 3. Upload Project Files

> **Note:** Pre-built frontend assets are already included inside `public/assets/`, so **Node.js / NPM is NOT required** on shared hosting.

### Option A: Point Domain Document Root to `public/` (Recommended)
1. Upload the project folder outside `public_html` (e.g., `/home/cpaneluser/pathology`).
2. In cPanel **Domains**, set the domain/subdomain Document Root to `/home/cpaneluser/pathology/public`.

### Option B: Upload Directly into `public_html/`
1. Upload all project files directly into `public_html/` (including hidden files like `.htaccess` and `.env`).
2. The root `.htaccess` automatically blocks private directories (`app/`, `config/`, `database/`, `storage/logs/`, `.env`, etc.) and routes web traffic into `public/`.

---

## 4. Install Composer Dependencies (if `vendor/` is not uploaded)

If you uploaded via Git or without `vendor/`:

```bash
composer install --no-dev --optimize-autoloader
```

*(If your shared hosting has no SSH access, run `composer install --no-dev --optimize-autoloader` on your local machine and upload the `vendor/` folder inside your zip.)*

---

## 5. Configure `.env`

Copy `.env.example` to `.env` and update the values:

```env
APP_NAME="Pathology SaaS"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_cpanel_db_name
DB_USERNAME=your_cpanel_db_user
DB_PASSWORD=your_cpanel_db_password

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync

FILESYSTEM_DISK=r2
LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK=local

R2_ACCESS_KEY_ID=your_r2_access_key
R2_SECRET_ACCESS_KEY=your_r2_secret_key
R2_REGION=auto
R2_BUCKET=your_r2_bucket
R2_ENDPOINT=https://your-account-id.r2.cloudflarestorage.com
R2_URL=https://your-public-r2-domain.com
R2_USE_PATH_STYLE_ENDPOINT=false
```

Generate the application key (via SSH):

```bash
php artisan key:generate
```

---

## 6. Run Migrations & Seeders

Via SSH on the server:

```bash
php artisan migrate --force
php artisan db:seed --force
```

*(If SSH is unavailable, run `php artisan migrate --force && php artisan db:seed --force` against a local MySQL database, export the `.sql` dump, and import it into **phpMyAdmin** in cPanel.)*

---

## 7. Folder Permissions & Storage Link

Ensure writable permissions on:
- `storage/` (recursively `755` or `775`)
- `bootstrap/cache/` (`755` or `775`)

Create the storage symlink (optional if using R2, supported automatically):

```bash
php artisan storage:link
```

*(If `symlink()` is disabled on your shared host, the built-in `/storage/{path}` fallback route automatically serves local public files.)*

---

## 8. Optimize & Cache for Production

```bash
php artisan optimize
```

Whenever you update `.env`, clear and rebuild caches:

```bash
php artisan optimize:clear
php artisan optimize
```

---

## 9. Setup Cron Job (Daily Database Backup to R2)

In cPanel **Cron Jobs**, add a cron job running every minute:

```bash
* * * * * /usr/local/bin/php /home/cpaneluser/pathology/artisan schedule:run >> /dev/null 2>&1
```

This triggers the scheduled `db:backup-to-r2` command daily at `00:00` (`Asia/Kolkata`). It automatically uses `mysqldump` when available or falls back to a pure-PHP PDO MySQL export if `exec()` is disabled on shared hosting.

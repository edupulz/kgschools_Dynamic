# Hostinger Deployment Guide — KG Schools Dynamic Website

This guide explains how to deploy the KG Schools PHP + MySQL application to Hostinger shared hosting (or VPS) using PHP 8.3+ and MariaDB/MySQL.

---

## 1. Server Requirements
- **PHP**: `8.3` or higher (configured in Hostinger **hPanel → Advanced → PHP Configuration**)
- **Required PHP Extensions**: `pdo_mysql`, `mbstring`, `fileinfo`, `gd`, `openssl`, `zip`
- **Database**: MySQL `8.0+` or MariaDB `10.6+` (with `utf8mb4_unicode_ci`)
- **SSH Access** (recommended for Composer and running migrations)

---

## 2. Folder Layout on Shared Hosting
On Hostinger, keep all application code, configuration, and private storage **outside** `public_html/`:

```text
/home/<username>/domains/<domain>/
├── app/
├── config/
│   ├── config.example.php
│   └── config.local.php       # Production secrets (never commit to Git)
├── database/
│   ├── migrations/
│   ├── migrate.php
│   └── seed.php
├── storage/
│   ├── .htaccess              # Denies direct HTTP access
│   ├── logs/
│   └── resumes/               # Private job applicant resumes
├── vendor/                    # Installed via Composer
├── views/
├── composer.json
├── composer.lock
└── public_html/               # ONLY the contents of local public/ go here
    ├── .htaccess
    ├── index.php
    ├── admin-assets/
    ├── css/
    ├── images/
    ├── js/
    └── uploads/
        └── .htaccess          # Blocks PHP/script execution in uploads/
```

---

## 3. `public_html/index.php` Paths
Because `public/` is mapped directly to `public_html/` (one level below `/home/<username>/domains/<domain>/`), `dirname(__DIR__)` inside `public_html/index.php` already resolves to the parent directory containing `app/`, `vendor/`, `config/`, `views/`, and `storage/`:

```php
$vendorAutoload = dirname(__DIR__) . '/vendor/autoload.php';
```

If your Hostinger setup places `public_html/` at `/home/<username>/public_html/` and the application folder in `/home/<username>/kg-schools-app/`, update the `dirname(__DIR__)` base path in `public_html/index.php` (and `public_dir` / `resume_dir` in `config/config.local.php`) to point to `/home/<username>/kg-schools-app`.

---

## 4. Install Composer Dependencies
Connect via SSH into `/home/<username>/domains/<domain>/` and run:

```bash
composer install --no-dev --optimize-autoloader --no-interaction
```

*(If deploying without SSH, run `composer install --no-dev --optimize-autoloader` locally on PHP 8.3+ and upload the generated `vendor/` directory.)*

---

## 5. Create `config/config.local.php`
Copy `config/config.example.php` to `config/config.local.php` and update all production values:

```php
<?php

declare(strict_types=1);

return [
    'app' => [
        'name' => 'KG SCHOOLS',
        'env' => 'production',
        'debug' => false,
        'url' => 'https://www.kgschools.org',
        'timezone' => 'Asia/Kolkata',
        'default_school_slug' => 'kg-schools',
    ],
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'database' => 'u123456_kg_schools',
        'username' => 'u123456_kg_user',
        'password' => 'STRONG_DB_PASSWORD',
        'charset' => 'utf8mb4',
    ],
    'session' => [
        'name' => 'kg_schools_session',
        'lifetime' => 7200,
        'secure' => true,      // Requires HTTPS
        'httponly' => true,
        'samesite' => 'Lax',
    ],
    'mail' => [
        'host' => 'smtp.hostinger.com',
        'port' => 465,
        'username' => 'noreply@kgschools.org',
        'password' => 'STRONG_SMTP_PASSWORD',
        'encryption' => 'ssl', // 'ssl' (465) or 'tls' (587)
        'from_address' => 'noreply@kgschools.org',
        'from_name' => 'KG Matric Hr. Sec. School',
    ],
    'uploads' => [
        'max_image_bytes' => 5 * 1024 * 1024,
        'max_resume_bytes' => 5 * 1024 * 1024,
        'public_dir' => __DIR__ . '/../public_html/uploads',
        'resume_dir' => __DIR__ . '/../storage/resumes',
    ],
];
```

> **Important**: Set `app.debug` to `false` in production so PHP errors are logged to `storage/logs/app.log` and never displayed to visitors.

---

## 6. Run Database Migrations & Seed
From `/home/<username>/domains/<domain>/`:

```bash
php database/migrate.php
php database/seed.php
```

After seeding:
1. Sign in to `https://www.kgschools.org/admin/login` using the seeded Super Admin account (`admin@kgschools.org` / `Admin@12345`).
2. Immediately change the Super Admin password under **Profile**, and remove or disable any unused test accounts.

---

## 7. Folder Permissions
Ensure PHP can write to logs, private resumes, and public uploads, while keeping other directories read-only:

```bash
chmod 755 storage storage/logs storage/resumes public_html/uploads
chmod 640 config/config.local.php
```

Verify that:
- `public_html/uploads/.htaccess` is present (blocks `.php` and script execution in `uploads/`).
- `storage/.htaccess` is present (denies direct HTTP access).

---

## 8. SSL & HTTPS Enforcement
1. Enable **Free SSL (Let's Encrypt)** in Hostinger **hPanel → Security → SSL**.
2. Keep `'secure' => true` under `session` in `config/config.local.php`.
3. Add an HTTPS redirect at the top of `public_html/.htaccess` (inside `<IfModule mod_rewrite.c>` after `RewriteEngine On`):

```apache
RewriteCond %{HTTPS} !=on
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

---

## 9. Backups & Post-Deploy Verification
### Automated Backups
- **Hostinger Backups**: Enable daily/weekly automated backups in hPanel.
- **Database Cron Backup**: Schedule a daily `mysqldump` cron job storing compressed SQL backups outside `public_html/`:
  ```bash
  mysqldump -u u123456_kg_user -p'STRONG_DB_PASSWORD' u123456_kg_schools | gzip > /home/<username>/backups/kg_schools_$(date +\%F).sql.gz
  ```
- **Files to Back Up**: `public_html/uploads/`, `storage/resumes/`, and `config/config.local.php`.

### Post-Deploy Smoke Checklist
- `https://www.kgschools.org/` and all subpages return `200 OK`.
- `https://www.kgschools.org/sitemap.xml` and `/robots.txt` return valid responses.
- `https://www.kgschools.org/non-existent-page` returns `404 Not Found`.
- `https://www.kgschools.org/uploads/test.php` (if any script is placed there) is blocked (`403`).
- Submit a test admission enquiry and verify email delivery via Hostinger SMTP.

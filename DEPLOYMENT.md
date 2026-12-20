# Inana Dollar App — Production Deployment Guide (PHP Hosting)

> **Important:** Laravel requires a **PHP-compatible hosting environment** (PHP 8.2+ with MySQL/MariaDB). Static-only hosts like Cloudflare Pages alone cannot run the Laravel backend.

## 1. Hosting Requirements
- PHP **8.2+** with extensions: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `zip`
- Composer **2.x**
- MySQL **8.0+** or MariaDB **10.4+**
- HTTPS / SSL certificate (required for secure session cookies and signed verification links)

## 2. Server Setup Steps
1. Upload the project files to your server (e.g., `/var/www/inana`), **excluding** `.env`, `vendor/`, and `legacy_frontend/` if not needed.
2. Point the web server document root strictly to **`/var/www/inana/public`** (never the project root, so `.env` and source code stay inaccessible).
3. Install PHP dependencies for production:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
4. Copy `.env.example` to `.env` and fill in production values:
   ```env
   APP_NAME="Inana Dollar App"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://your-domain.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=dolla
   DB_USERNAME=your_db_user
   DB_PASSWORD=your_strong_db_password

   SESSION_SECURE_COOKIE=true
   SESSION_HTTP_ONLY=true
   SESSION_SAME_SITE=lax

   MAIL_MAILER=smtp
   MAIL_SCHEME=smtp
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_ENCRYPTION=tls
   MAIL_USERNAME=Trustinterninvestment@gmail.com
   MAIL_PASSWORD="your-newly-generated-16-char-gmail-app-password"
   MAIL_FROM_ADDRESS="Trustinterninvestment@gmail.com"
   MAIL_FROM_NAME="${APP_NAME}"
   ```
5. Generate an application key (only once per environment):
   ```bash
   php artisan key:generate
   ```
6. Create the MySQL database `dolla` (`utf8mb4_unicode_ci`) on your host, then run migrations:
   ```bash
   php artisan migrate --force
   php artisan db:seed --class=AppSettingSeeder --force
   ```
   *(Create or promote your production admin account manually via `php artisan tinker`, using a strong unique password.)*
7. Set writable permissions for storage and cache:
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```
8. Cache config, routes, and views for fast production performance:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

## 3. Gmail SMTP Setup Notes
- Enable **2-Step Verification** on `Trustinterninvestment@gmail.com`.
- Generate a dedicated **App Password** under Google Account → Security → App passwords.
- Paste that 16-character password into `MAIL_PASSWORD` inside `.env` only — **never** commit `.env` to GitHub or place credentials in Blade/JS files.
- After updating `.env`, run `php artisan config:clear && php artisan config:cache`.

## 4. Security Checklist Before Going Live
- Confirm `APP_DEBUG=false` and `APP_ENV=production`.
- Confirm the seeded local admin (`admin@inana.local`) and demo user (`demo@inana.app`) passwords are changed or removed in production.
- Verify `/admin` returns `403 Forbidden` for regular user accounts.
- Keep all financial records clearly labelled as demonstrations until an authorised payment provider and compliance controls are integrated.

## 5. Local Development Quick Start
```bash
php artisan serve
```
Visit `http://127.0.0.1:8000`.

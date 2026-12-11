# Salisdev (`salisdev.com`) — cPanel Production Deployment Checklist

## 1. Recommended cPanel Directory Layout
Keep Laravel core outside `public_html` for security:
- Upload Laravel root files (`app`, `bootstrap`, `config`, `database`, `lang`, `resources`, `routes`, `storage`, `vendor`, `.env`, `artisan`, `composer.json`) to `/home/<cpanel_user>/salisdev_core/`
- Copy contents of `public/` into `/home/<cpanel_user>/public_html/`
- Update `/home/<cpanel_user>/public_html/index.php` paths to point to `../salisdev_core/vendor/autoload.php` and `../salisdev_core/bootstrap/app.php`.

*(Alternative: if using cPanel Addon/Primary Domain Document Root pointing directly to `public/`, no `index.php` edit is needed.)*

## 2. Production `.env` Configuration
```env
APP_NAME="Salisdev"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://salisdev.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=salisdev_db
DB_USERNAME=salisdev_user
DB_PASSWORD=strong_db_password

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync

GEMINI_API_KEY=your_production_gemini_api_key
GEMINI_MODEL=gemini-2.5-flash
```

## 3. Artisan & Storage Commands (cPanel Terminal / SSH)
```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate --force
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 4. Security & Permissions
- Ensure `storage/` and `bootstrap/cache/` are writable (`chmod -R 775 storage bootstrap/cache`).
- Enforce HTTPS in cPanel AutoSSL / Cloudflare and keep `GEMINI_API_KEY` strictly in `.env` (never exposed to client JS).
- Change the seeded Admin password (`admin@salisdev.com` / `Salisdev@2026`) immediately after first login.

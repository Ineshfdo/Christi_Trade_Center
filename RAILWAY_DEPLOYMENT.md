# Railway Deployment Guide — Christi Trade Center

This repository is configured to build and run on Railway using `Dockerfile`, `railway.json`, and `docker/entrypoint.sh`.

## 1. Required Railway Services
1. **App Service** (built automatically from `Dockerfile` via `railway.json`).
2. **MySQL Service** (add **MySQL** in your Railway project).
3. *(Recommended)* **Persistent Volume** mounted at `/app/storage/app` on the App Service so uploaded product images, banners, and payment receipts survive container rebuilds.
   - Pre-seeded images in `storage/app/public/` are automatically copied into `/app/storage/app/public/` on boot without overwriting uploaded files.

## 2. Environment Variables (App Service -> Variables)
Set these in Railway before deploying:

```env
APP_NAME="Christi Trade Center"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:YOUR_GENERATED_APP_KEY
APP_URL=https://YOUR-DOMAIN.up.railway.app

LOG_CHANNEL=stderr
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
QUEUE_CONNECTION=database
CACHE_STORE=database

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_SCHEME=tls
MAIL_USERNAME=your-gmail@gmail.com
MAIL_PASSWORD=your-gmail-app-password
MAIL_FROM_ADDRESS=your-gmail@gmail.com
MAIL_FROM_NAME="${APP_NAME}"

GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI=https://YOUR-DOMAIN.up.railway.app/auth/google/callback
```

> **Note:** If you leave `DB_*` unmapped while `MYSQLHOST` / `MYSQL_URL` is injected by Railway MySQL, `config/database.php` automatically falls back to `mysql` and the `MYSQL*` variables for both `mysql` and `mysql_db2` (`db2_` prefix). Mapping `DB_*` explicitly with `${{MySQL.*}}` is still recommended.

## 3. Generating `APP_KEY`
If you have existing encrypted database values locally, copy the `APP_KEY` from your local `.env`. Otherwise generate a fresh one:
```bash
php artisan key:generate --show
```

## 4. Importing Existing Data (Optional)
If you want to restore an existing local MySQL database instead of starting from migrations/seeders:
```bash
mysqldump -u root -p christi_trade_center > backup.sql
mysql -h <MYSQLHOST> -P <MYSQLPORT> -u <MYSQLUSER> -p<MYSQLPASSWORD> <MYSQLDATABASE> < backup.sql
```

## 5. What `docker/entrypoint.sh` & `supervisord` Run Automatically
- Builds Vite production assets (`public/build/manifest.json`) during image build.
- Restores missing pre-seeded files into `storage/app/public/` and creates `public/storage` symlink.
- Fixes permissions on `storage/` and `bootstrap/cache/`.
- Waits for MySQL connectivity, runs `php artisan migrate --force`, and caches config/routes/views.
- Serves the app via Nginx + PHP-FPM on Railway's `$PORT` with healthcheck at `/up`.
- Runs `php artisan queue:work` and `php artisan schedule:work` (`products:notify-expiring` and `pos:email-daily-sales`) under Supervisor. (Set `RUN_QUEUE_WORKER=false` or `RUN_SCHEDULER=false` if moving them to dedicated Railway worker services.)

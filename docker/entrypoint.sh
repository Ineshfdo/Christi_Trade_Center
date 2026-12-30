#!/bin/sh
set -e

cd /app

# Ensure Laravel writable directories exist (including when a Railway Volume is mounted)
mkdir -p \
    /app/storage/app/private/receipts \
    /app/storage/app/public \
    /app/storage/framework/cache/data \
    /app/storage/framework/sessions \
    /app/storage/framework/views \
    /app/storage/logs \
    /app/bootstrap/cache

# Restore any missing pre-seeded product/banner images into storage/app/public without overwriting uploads
if [ -d /opt/seeded-storage-public ]; then
    cp -rn /opt/seeded-storage-public/. /app/storage/app/public/ || true
fi

# Ensure public/storage symlink points to storage/app/public
rm -rf /app/public/storage
php /app/artisan storage:link --force

# Render Nginx virtual host listening on Railway's assigned $PORT
export PORT="${PORT:-8080}"
envsubst '${PORT}' < /etc/nginx/templates/default.conf.template > /etc/nginx/sites-available/default

if [ -z "${APP_KEY:-}" ]; then
    echo "WARNING: APP_KEY is not set! Generate one with 'php artisan key:generate --show' and set it in Railway Variables." >&2
fi

# Clear any stale caches before bootstrapping
php /app/artisan optimize:clear || true

# Wait for database connectivity (useful when MySQL starts concurrently on Railway)
php -r '
require "/app/vendor/autoload.php";
$app = require "/app/bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

for ($i = 1; $i <= 15; $i++) {
    try {
        Illuminate\Support\Facades\DB::connection()->getPdo();
        fwrite(STDOUT, "Database connection established (" . config("database.default") . ").\n");
        exit(0);
    } catch (Throwable $e) {
        fwrite(STDERR, "Waiting for database (attempt {$i}/15): " . $e->getMessage() . "\n");
        sleep(2);
    }
}
fwrite(STDERR, "ERROR: Could not connect to the database. Check DB_* or MYSQL* environment variables.\n");
exit(1);
'

# Run database migrations
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php /app/artisan migrate --force
fi

# Cache configuration, routes, and Blade views for production
php /app/artisan config:cache
php /app/artisan route:cache
php /app/artisan view:cache

# Ensure www-data owns storage and bootstrap/cache after root artisan commands
chown -R www-data:www-data /app/storage /app/bootstrap/cache
chmod -R ug+rwX /app/storage /app/bootstrap/cache

echo "Starting Christi Trade Center on port ${PORT}..."
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf

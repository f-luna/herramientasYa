#!/bin/sh
set -eu

cd /var/www/html

mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

if [ ! -f vendor/autoload.php ]; then
    echo "[entrypoint] Installing Composer dependencies..."
    composer install --no-interaction --prefer-dist --no-progress
fi

chown -R www-data:www-data storage bootstrap/cache
find storage bootstrap/cache -type d -exec chmod 775 {} +
find storage bootstrap/cache -type f -exec chmod 664 {} +

if [ -f artisan ] && [ ! -L public/storage ]; then
    php artisan storage:link --no-interaction || true
fi

if [ "${RUN_MIGRATIONS:-true}" = "true" ] && [ -f artisan ] && [ -f .env ]; then
    echo "[entrypoint] Running database migrations..."
    su -s /bin/sh www-data -c "php artisan migrate --force --no-interaction"
fi

exec "$@"

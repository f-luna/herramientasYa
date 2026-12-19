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
    if [ "${COMPOSER_NO_DEV:-0}" = "1" ] || [ "${COMPOSER_NO_DEV:-0}" = "true" ]; then
        composer install --no-interaction --prefer-dist --no-progress --no-dev --optimize-autoloader
    else
        composer install --no-interaction --prefer-dist --no-progress
    fi
fi

chown -R www-data:www-data storage bootstrap/cache
find storage bootstrap/cache -type d -exec chmod 775 {} +
find storage bootstrap/cache -type f -exec chmod 664 {} +

if [ -f .env ]; then
    chgrp www-data .env 2>/dev/null || true
    chmod 640 .env 2>/dev/null || true
fi

if [ -f artisan ] && [ ! -L public/storage ]; then
    php artisan storage:link --no-interaction || true
fi

if [ "${RUN_MIGRATIONS:-true}" = "true" ] && [ -f artisan ] && [ -f .env ]; then
    echo "[entrypoint] Running database migrations..."
    su -s /bin/sh www-data -c "php artisan migrate --force --no-interaction"
fi

exec "$@"

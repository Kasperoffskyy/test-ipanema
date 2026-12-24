#!/bin/sh
set -e

if [ -z "$APP_KEY" ]; then
    echo "APP_KEY не задан. Запустите ./start.sh — он создаст .env с ключом." >&2
    exit 1
fi

# Миграции и демо-данные — только в основном контейнере приложения (не в воркере очереди).
if [ "$1" = "php-fpm" ]; then
    php artisan migrate --force
    if [ "$SEED_DEMO" = "true" ]; then
        php artisan db:seed --force
    fi
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"

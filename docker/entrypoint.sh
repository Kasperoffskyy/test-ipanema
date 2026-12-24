#!/bin/sh
set -e

# Миграции — только в основном контейнере приложения (не в воркере очереди).
if [ "$1" = "php-fpm" ]; then
    php artisan migrate --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"

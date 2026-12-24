# syntax=docker/dockerfile:1
# Контекст сборки — папка web (Laravel), файлы из docker/ приходят доп. контекстом «docker» (см. docker-compose.yml).

# ---------- PHP-зависимости ----------
FROM composer:2 AS vendor
WORKDIR /app
ARG INSTALL_DEV=false
COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-scripts --no-autoloader \
    $( [ "$INSTALL_DEV" = "true" ] || echo --no-dev )
COPY . .
RUN composer dump-autoload --optimize $( [ "$INSTALL_DEV" = "true" ] || echo --no-dev )

# ---------- Фронт: Vite + Vue ----------
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json* ./
RUN npm install --no-audit --no-fund
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

# ---------- PHP-FPM: приложение и воркер очереди ----------
FROM php:8.5-fpm-alpine AS app
COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_mysql redis opcache pcntl \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
WORKDIR /var/www/html
COPY --chown=www-data:www-data --from=vendor /app ./
COPY --chown=www-data:www-data --from=assets /app/public/build ./public/build
COPY --from=docker --chmod=755 entrypoint.sh /usr/local/bin/entrypoint
USER www-data
ENTRYPOINT ["entrypoint"]
CMD ["php-fpm"]

# ---------- nginx: статика + проксирование в php-fpm ----------
FROM nginx:1.29-alpine AS web
COPY --from=docker nginx.conf /etc/nginx/conf.d/default.conf
COPY --from=vendor /app/public /var/www/html/public
COPY --from=assets /app/public/build /var/www/html/public/build

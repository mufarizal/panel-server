# ---------- 1. Library PHP ----------
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --ignore-platform-req='ext-*'
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-scripts --ignore-platform-req='ext-*'

# ---------- 2. CSS dan JS (Vite + Tailwind) ----------
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm run build

# ---------- 3. Image akhir ----------
FROM serversideup/php:8.4-fpm-nginx

USER root

# Samakan UID/GID user www-data dengan akun di server,
# supaya panel membaca (dan nanti menulis) folder project sebagai akun itu.
ARG PUID=1000
ARG PGID=1000
RUN docker-php-serversideup-set-id www-data $PUID:$PGID \
    && docker-php-serversideup-set-file-permissions --owner $PUID:$PGID --service nginx

# Docker CLI saja (tanpa daemon). Versi disamakan dengan daemon di server (26.x).
COPY --from=docker:26-cli /usr/local/bin/docker /usr/local/bin/docker

WORKDIR /var/www/html

COPY --chown=www-data:www-data . .

COPY --from=vendor --chown=www-data:www-data /app/vendor ./vendor
COPY --from=assets --chown=www-data:www-data /app/public/build ./public/build

# Hapus cache lama dari environment development
RUN rm -f bootstrap/cache/*.php \
    && mkdir -p storage/framework/views \
       storage/framework/cache/data \
       storage/framework/sessions \
       storage/logs \
       bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

USER www-data

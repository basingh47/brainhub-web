# syntax=docker/dockerfile:1

############################################
# Stage 1: build frontend assets (Vite + Tailwind)
############################################
FROM node:24-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json .npmrc ./
RUN npm ci

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm run build


############################################
# Stage 2: PHP app (nginx + PHP-FPM, listens on port 8080)
############################################
FROM serversideup/php:8.3-fpm-nginx

# Extra PHP extensions (pdo_mysql, pdo_pgsql, zip, opcache, redis are already included)
USER root
RUN install-php-extensions intl bcmath gd
USER www-data

ENV PHP_OPCACHE_ENABLE=1 \
    # On start: storage:link, migrate --force, optimize (config/route/view cache)
    AUTORUN_ENABLED=true

WORKDIR /var/www/html

# Install PHP dependencies first (cached unless composer files change)
COPY --chown=www-data:www-data composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader

# App code
COPY --chown=www-data:www-data . .

# Built assets from stage 1
COPY --chown=www-data:www-data --from=assets /app/public/build ./public/build

# Optimized autoloader + package discovery
RUN composer dump-autoload --optimize --no-dev

EXPOSE 8080

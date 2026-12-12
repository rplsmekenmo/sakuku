# syntax=docker/dockerfile:1

# -----------------------------------------------------------------------------
# Stage 1: Build Vite frontend assets
# -----------------------------------------------------------------------------
FROM node:22-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public

RUN npm run build

# -----------------------------------------------------------------------------
# Stage 2: Production PHP + FrankenPHP runtime
# -----------------------------------------------------------------------------
FROM dunglas/frankenphp:1-php8.4

WORKDIR /app

# Install PHP extensions needed by Laravel, Neon PostgreSQL, DomPDF, and Laravel Excel
RUN install-php-extensions \
    pdo_pgsql \
    pgsql \
    gd \
    zip \
    intl \
    bcmath \
    opcache

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install PHP dependencies first to maximize layer caching
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# Copy application files and compiled Vite assets
COPY . .
COPY --from=assets /app/public/build ./public/build

# Vercel containers have a read-only root filesystem except /tmp;
# map Laravel storage to /tmp/storage so runtime caches, views, and PDF/Excel exports work.
RUN rm -rf /app/storage \
    && ln -s /tmp/storage /app/storage \
    && mkdir -p \
        /tmp/storage/app/public \
        /tmp/storage/app/private \
        /tmp/storage/fonts \
        /tmp/storage/framework/cache/data \
        /tmp/storage/framework/cache/laravel-excel \
        /tmp/storage/framework/sessions \
        /tmp/storage/framework/views \
        /tmp/storage/logs \
    && composer dump-autoload --optimize --no-dev \
    && php artisan package:discover --ansi

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    SESSION_DRIVER=database \
    CACHE_STORE=database \
    QUEUE_CONNECTION=database \
    VIEW_COMPILED_PATH=/tmp/storage/framework/views

EXPOSE 80

CMD ["sh", "-c", "mkdir -p /tmp/storage/app/public /tmp/storage/app/private /tmp/storage/fonts /tmp/storage/framework/cache/data /tmp/storage/framework/cache/laravel-excel /tmp/storage/framework/sessions /tmp/storage/framework/views /tmp/storage/logs && exec frankenphp php-server --root=/app/public --listen=0.0.0.0:${PORT:-80}"]

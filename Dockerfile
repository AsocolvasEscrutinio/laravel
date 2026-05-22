# syntax=docker/dockerfile:1.7

############################
# Stage 1: Frontend assets
############################
FROM node:20-alpine AS frontend

WORKDIR /app

# Install JS dependencies with lockfile for reproducible builds
COPY package.json package-lock.json* ./
RUN npm ci

# Build Vite assets for production
COPY . .
RUN npm run build

############################################
# Stage 2: PHP + FrankenPHP runtime (single container)
############################################
FROM dunglas/frankenphp:1.2-php8.3-alpine AS app

WORKDIR /app

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    COMPOSER_ALLOW_SUPERUSER=1

# System libraries required to compile/install PHP extensions
RUN apk add --no-cache \
        bash \
        git \
        unzip \
        icu-dev \
        libzip-dev \
        zlib-dev \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        oniguruma-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        gd \
        intl \
        zip \
        opcache \
        pcntl \
    && apk del --no-network \
        icu-dev \
        libzip-dev \
        zlib-dev \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        oniguruma-dev \
        $PHPIZE_DEPS

# Composer binary
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install PHP dependencies first (better cache layer)
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --prefer-dist \
    --optimize-autoloader

# Copy app source
COPY . .

# Inject built frontend assets from Node stage
COPY --from=frontend /app/public/build /app/public/build

# Laravel writable directories permissions
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwx storage bootstrap/cache

EXPOSE 80 443

# Cache optimizations on container boot using runtime env vars.
# Route cache can fail if closure routes exist, so it falls back to route:clear.
CMD ["sh", "-c", "php artisan config:cache && (php artisan route:cache || php artisan route:clear) && php artisan view:cache && exec frankenphp php-server --listen 0.0.0.0:80 --root public"]

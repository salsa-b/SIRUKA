# ==============================================================================
# Stage 1: Frontend Asset Builder (Node 20 Alpine + Vite + Tailwind CSS v4)
# ==============================================================================
FROM node:20-alpine AS frontend

WORKDIR /app

# Copy manifest & optional lockfile; prefer reproducible npm ci when lockfile exists
COPY package.json package-lock.json* .npmrc* ./
RUN if [ -f package-lock.json ]; then \
        npm ci; \
    else \
        npm install --no-audit --no-fund; \
    fi

# Copy frontend source files and Blade/PHP templates scanned by Vite & Tailwind CSS
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
COPY app ./app

# Compile production frontend bundle to /app/public/build
RUN npm run build

# ==============================================================================
# Stage 2: Production PHP-FPM Runtime (PHP 8.3 FPM Alpine, Non-Root www-data)
# ==============================================================================
FROM php:8.3-fpm-alpine AS app

# Install minimal runtime shared libraries & build required Laravel PHP extensions
RUN set -eux; \
    apk add --no-cache \
        tzdata \
        libpq \
        libpng \
        libjpeg-turbo \
        freetype \
        libwebp \
        oniguruma \
        icu-libs \
        libzip \
    ; \
    apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        postgresql-dev \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        libwebp-dev \
        oniguruma-dev \
        icu-dev \
        libzip-dev \
        linux-headers \
    ; \
    docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp; \
    docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        pdo_pgsql \
        mbstring \
        gd \
        bcmath \
        exif \
        pcntl \
        opcache \
    ; \
    cp /usr/share/zoneinfo/Asia/Jakarta /etc/localtime; \
    echo "Asia/Jakarta" > /etc/timezone; \
    apk del .build-deps; \
    rm -rf /tmp/* /var/cache/apk/*

# Copy Composer 2 binary from official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Apply production PHP ini tuning
COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-siruka.ini

WORKDIR /var/www/html

# Install production PHP dependencies first to maximize Docker build cache reuse
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction \
    --no-progress \
    --prefer-dist \
    --no-scripts

# Copy application source code
COPY . .

# Copy compiled Vite assets from Stage 1
COPY --from=frontend /app/public/build ./public/build

# Finalize optimized autoloader, discover packages, and stage public assets for Nginx sync
RUN composer dump-autoload --no-dev --optimize --no-interaction \
    && php artisan package:discover --ansi \
    && cp -a /var/www/html/public /var/www/public-dist

# Install container entrypoint (strip CR for cross-platform safety) and remove infra files from webroot
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && rm -rf /var/www/html/docker

# Prepare writable directories and set ownership to non-root user www-data
RUN mkdir -p \
        /var/www/html/storage/app/private \
        /var/www/html/storage/app/public \
        /var/www/html/storage/framework/cache/data \
        /var/www/html/storage/framework/cache/locks \
        /var/www/html/storage/framework/sessions \
        /var/www/html/storage/framework/views \
        /var/www/html/storage/logs \
        /var/www/html/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html /var/www/public-dist \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Enforce non-root execution for container security
USER www-data

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]

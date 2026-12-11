
# =========================================================
# Stage 1: Build frontend assets
# =========================================================
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package*.json ./

RUN npm ci

COPY . .

RUN npm run build


# =========================================================
# Stage 2: PHP production image
# =========================================================
FROM php:8.5-fpm-bookworm AS production

WORKDIR /var/www/html


# ---------------------------------------------------------
# Install system dependencies
# ---------------------------------------------------------
RUN apt-get update && apt-get install -y --no-install-recommends \
    nginx \
    supervisor \
    gettext-base \
    git \
    unzip \
    libpq-dev \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libcurl4-openssl-dev \
    && rm -rf /var/lib/apt/lists/*


# ---------------------------------------------------------
# Configure GD
# ---------------------------------------------------------
RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg


# ---------------------------------------------------------
# Install PHP extensions
# OPcache is already included in PHP 8.5.
# Do not install it separately.
# ---------------------------------------------------------
RUN docker-php-ext-install bcmath

RUN docker-php-ext-install curl

RUN docker-php-ext-install exif

RUN docker-php-ext-install gd

RUN docker-php-ext-install intl

RUN docker-php-ext-install mbstring

RUN docker-php-ext-install pcntl

RUN docker-php-ext-install pdo_pgsql

RUN docker-php-ext-install xml

RUN docker-php-ext-install zip


# ---------------------------------------------------------
# Install Composer
# ---------------------------------------------------------
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer


# ---------------------------------------------------------
# Copy Laravel application
# ---------------------------------------------------------
COPY . .


# ---------------------------------------------------------
# Install Laravel dependencies
# ---------------------------------------------------------
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-progress


# ---------------------------------------------------------
# Copy compiled frontend assets
# ---------------------------------------------------------
COPY --from=frontend /app/public/build ./public/build


# ---------------------------------------------------------
# Create Laravel storage directories
# ---------------------------------------------------------
RUN mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache


# ---------------------------------------------------------
# Set permissions
# ---------------------------------------------------------
RUN chown -R www-data:www-data \
    storage \
    bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache


# ---------------------------------------------------------
# Configure PHP production settings
# ---------------------------------------------------------
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

RUN echo "memory_limit=256M" > "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "upload_max_filesize=10M" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "post_max_size=12M" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "max_execution_time=60" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "opcache.enable=1" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "opcache.enable_cli=0" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "opcache.memory_consumption=128" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "opcache.interned_strings_buffer=16" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "opcache.max_accelerated_files=20000" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "opcache.validate_timestamps=0" >> "$PHP_INI_DIR/conf.d/production.ini"


# ---------------------------------------------------------
# Nginx configuration
# ---------------------------------------------------------
COPY docker/nginx/default.conf.template /etc/nginx/templates/default.conf.template


# ---------------------------------------------------------
# Supervisor configuration
# ---------------------------------------------------------
COPY docker/supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf


# ---------------------------------------------------------
# Entrypoint
# ---------------------------------------------------------
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

# Normalize line endings and ensure executable permissions
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh


# ---------------------------------------------------------
# Expose Render port
# ---------------------------------------------------------
EXPOSE 10000


# ---------------------------------------------------------
# Start application
# ---------------------------------------------------------
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

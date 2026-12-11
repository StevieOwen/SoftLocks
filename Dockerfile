
# =========================================================
# STAGE 1: BUILD FRONTEND ASSETS
# =========================================================
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package*.json ./

RUN npm ci

COPY . .

RUN npm run build


# =========================================================
# STAGE 2: PHP + NGINX APPLICATION
# =========================================================
FROM php:8.5-fpm-bookworm

WORKDIR /var/www/html

# ---------------------------------------------------------
# Install system dependencies and PHP extensions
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
    && docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
    && docker-php-ext-install \
        bcmath \
        curl \
        exif \
        gd \
        intl \
        mbstring \
        opcache \
        pcntl \
        pdo_pgsql \
        xml \
        zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*


# ---------------------------------------------------------
# Install Composer
# ---------------------------------------------------------
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer


# ---------------------------------------------------------
# Copy Laravel application
# ---------------------------------------------------------
COPY . .


# ---------------------------------------------------------
# Install Laravel production dependencies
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
# Configure PHP production settings
# ---------------------------------------------------------
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

RUN echo "memory_limit=256M" > "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "upload_max_filesize=10M" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "post_max_size=12M" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "max_execution_time=60" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "opcache.enable=1" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "opcache.enable_cli=1" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "opcache.memory_consumption=128" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "opcache.interned_strings_buffer=16" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "opcache.max_accelerated_files=20000" >> "$PHP_INI_DIR/conf.d/production.ini" \
    && echo "opcache.validate_timestamps=0" >> "$PHP_INI_DIR/conf.d/production.ini"


# ---------------------------------------------------------
# Configure Nginx
# ---------------------------------------------------------
COPY docker/nginx.conf.template /etc/nginx/templates/default.conf.template


# ---------------------------------------------------------
# Configure Supervisor
# ---------------------------------------------------------
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf


# ---------------------------------------------------------
# Copy entrypoint script
# ---------------------------------------------------------
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN chmod +x /usr/local/bin/entrypoint.sh


# ---------------------------------------------------------
# Create Laravel writable directories
# ---------------------------------------------------------
RUN mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    /var/log/supervisor \
    && chown -R www-data:www-data \
        storage \
        bootstrap/cache \
        /var/log/supervisor


# ---------------------------------------------------------
# Expose Render port
# ---------------------------------------------------------
EXPOSE 10000

ENTRYPOINT ["entrypoint.sh"]


#!/bin/sh

set -e

cd /var/www/html

echo "Preparing Laravel application..."

mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache

# Generate Nginx configuration using Render's PORT variable.
export PORT="${PORT:-10000}"

envsubst '${PORT}' \
    < /etc/nginx/templates/default.conf.template \
    > /etc/nginx/conf.d/default.conf

# Clear stale cached configuration.
php artisan optimize:clear

# Cache Laravel configuration and routes in production.
if [ "$APP_ENV" = "production" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

echo "Starting application..."

exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf

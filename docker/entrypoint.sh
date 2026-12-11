
#!/bin/bash

set -e

cd /var/www/html

# Create Laravel storage directories
mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Set permissions
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Set default Render port
export PORT="${PORT:-10000}"

# Generate Nginx configuration
envsubst '${PORT}' \
    < /etc/nginx/templates/default.conf.template \
    > /etc/nginx/conf.d/default.conf

# Optimize Laravel for production
if [ "${APP_ENV:-production}" = "production" ]; then
    php artisan optimize
fi

# Start Supervisor
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf


#!/bin/sh

set -e

cd /var/www/html

# Use Render's assigned port.
export PORT="${PORT:-10000}"

# Generate Nginx configuration using only the PORT variable.
envsubst '${PORT}' \
    < /etc/nginx/templates/default.conf.template \
    > /etc/nginx/conf.d/default.conf

# Ensure Laravel writable directories have correct permissions.
mkdir -p storage/framework/cache \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache

# Cache Laravel configuration, routes, events and views
# using the runtime environment variables.
if [ "${APP_ENV:-production}" = "production" ]; then
    php artisan optimize
fi

# Start Supervisor, Nginx and PHP-FPM.
exec "$@"

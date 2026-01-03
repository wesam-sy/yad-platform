#!/usr/bin/env bash
set -e

# Laravel optimizations
php artisan config:clear || true
php artisan cache:clear || true
php artisan route:clear || true
php artisan view:clear || true

# If you use storage
php artisan storage:link || true

# Run migrations if DB is configured
php artisan migrate --force || true

# Cache for production
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Start supervisor (nginx + php-fpm)
exec /usr/bin/supervisord -c /etc/supervisord.conf

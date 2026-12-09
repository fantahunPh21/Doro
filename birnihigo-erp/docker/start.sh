#!/usr/bin/env bash

mkdir -p /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/framework/cache \
         /var/www/html/storage/logs \
         /var/www/html/storage/app/public/company-logos \
         /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

(
    php artisan filament:assets || true
    php artisan storage:link --force || true
    php artisan migrate --force || echo "WARNING: migrate failed"
    php artisan db:seed --force || echo "WARNING: db:seed failed"
    chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
) &

echo "Starting Apache immediately on 0.0.0.0:8080..."
exec apache2-foreground

#!/usr/bin/env bash

mkdir -p /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/framework/cache \
         /var/www/html/storage/logs \
         /var/www/html/storage/app/public/company-logos \
         /var/www/html/bootstrap/cache

php artisan filament:assets || true
php artisan storage:link --force || true

echo "Running migrations..."
php artisan migrate --force || echo "WARNING: migrate failed"

echo "Running seeders..."
php artisan db:seed --force || echo "WARNING: db:seed failed"

php artisan filament:optimize || true
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

echo "Starting Apache on 0.0.0.0:8080..."
exec apache2-foreground

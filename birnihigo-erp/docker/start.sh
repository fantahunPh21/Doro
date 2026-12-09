#!/usr/bin/env bash

mkdir -p /var/www/html/storage/app/public/company-logos
php artisan storage:link --force || true

echo "Running migrations..."
php artisan migrate --force || echo "WARNING: migrate failed"

echo "Running seeders..."
php artisan db:seed --force || echo "WARNING: db:seed failed"

php artisan filament:optimize || true
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

echo "Starting Apache on 0.0.0.0:8080..."
exec apache2-foreground

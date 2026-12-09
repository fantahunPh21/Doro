FROM php:8.3-apache

RUN apt-get update && apt-get install -y \
    git unzip libicu-dev libzip-dev libpq-dev libpng-dev libonig-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql intl zip mbstring bcmath \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY birnihigo-erp /var/www/html

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && mkdir -p /var/www/html/storage/framework/sessions \
                /var/www/html/storage/framework/views \
                /var/www/html/storage/framework/cache \
                /var/www/html/storage/logs \
                /var/www/html/storage/app/public/company-logos \
                /var/www/html/bootstrap/cache \
    && sed -i 's/\r$//' /var/www/html/docker/start.sh \
    && chmod +x /var/www/html/docker/start.sh \
    && php artisan filament:assets \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

RUN printf "Listen 0.0.0.0:8080\n" > /etc/apache2/ports.conf \
    && printf "<VirtualHost *:8080>\n\tDocumentRoot /var/www/html/public\n\t<Directory /var/www/html/public>\n\t\tAllowOverride All\n\t\tRequire all granted\n\t</Directory>\n\tErrorLog \${APACHE_LOG_DIR}/error.log\n\tCustomLog \${APACHE_LOG_DIR}/access.log combined\n</VirtualHost>\n" > /etc/apache2/sites-available/000-default.conf \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf \
    && apache2ctl -t

EXPOSE 8080

CMD ["bash", "/var/www/html/docker/start.sh"]

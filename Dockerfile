FROM php:8.4-fpm-alpine

RUN apk add --no-cache \
    libpq-dev \
    libzip-dev \
    unzip \
    libpng-dev \
    icu-dev \
    oniguruma-dev \
    && docker-php-ext-install pdo pdo_pgsql zip bcmath mbstring exif pcntl gd intl \
    && pecl install redis \
    && docker-php-ext-enable redis

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

COPY . .
RUN composer dump-autoload --optimize \
    && php artisan config:cache \
    && php artisan route:cache \
    && php artisan view:cache

RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]

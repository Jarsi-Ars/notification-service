FROM php:8.3-fpm-alpine

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN apk add --no-cache bash git libpq-dev icu-dev libzip-dev oniguruma-dev \
    && docker-php-ext-configure intl \
    && docker-php-ext-install pdo_pgsql intl zip mbstring

WORKDIR /var/www

COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-progress --no-scripts

CMD ["php-fpm"]

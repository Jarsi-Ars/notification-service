FROM php:8.3-fpm-alpine

ARG PUID=1000
ARG PGID=1000

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN apk add --no-cache \
        bash git curl libpq-dev icu-dev libzip-dev oniguruma-dev linux-headers \
        $PHPIZE_DEPS shadow \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && docker-php-ext-configure intl \
    && docker-php-ext-install pdo_pgsql intl zip mbstring sockets pcntl \
    && groupmod -o -g ${PGID} www-data \
    && usermod  -o -u ${PUID} www-data \
    && apk del $PHPIZE_DEPS shadow \
    && git config --global --add safe.directory /var/www

WORKDIR /var/www

COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-progress --no-scripts

CMD ["php-fpm"]

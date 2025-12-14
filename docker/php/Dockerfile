FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    git unzip libsqlite3-dev libicu-dev \
    && docker-php-ext-install pdo_sqlite intl opcache

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
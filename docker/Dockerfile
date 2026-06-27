FROM php:8.5-fpm

# Biblioteki systemowe
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Rozszerzenia PHP
RUN docker-php-ext-install \
    pdo_mysql \
    mysqli \
    zip

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ARG UID=1000
ARG GID=1000

RUN addgroup --gid ${GID} app \
    && adduser --disabled-password --gecos "" \
       --uid ${UID} --gid ${GID} app

USER app

WORKDIR /var/www/html

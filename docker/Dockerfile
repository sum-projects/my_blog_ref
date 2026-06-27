FROM php:8.5-fpm

RUN docker-php-ext-install pdo_mysql mysqli

ARG UID=1000
ARG GID=1000

RUN addgroup --gid ${GID} app \
    && adduser --disabled-password --gecos "" \
       --uid ${UID} --gid ${GID} app

USER app

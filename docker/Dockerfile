# Imagem da aplicacao SFP (desenvolvimento). Espelha a producao: Apache + PHP 8.3.32.
FROM php:8.3.32-apache

ARG APP_UID=1000
ARG APP_GID=1000

RUN apt-get update && apt-get install -y --no-install-recommends \
        libpng-dev libjpeg-dev libfreetype6-dev tzdata \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" gd mysqli opcache \
    && a2enmod rewrite headers expires deflate \
    && rm -rf /var/lib/apt/lists/*

# O Apache roda com o mesmo UID/GID do usuario do servidor, para ler o codigo enviado por SFTP
RUN groupmod -o -g "${APP_GID}" www-data \
    && usermod -o -u "${APP_UID}" -g "${APP_GID}" www-data \
    && mkdir -p /var/www/dados/log/app /var/www/dados/uploads \
    && chown -R www-data:www-data /var/www/dados

# Base de producao; o zz-sfp.ini sobrepoe o que o servidor tem de diferente
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY php.ini /usr/local/etc/php/conf.d/zz-sfp.ini
COPY apache.conf /etc/apache2/conf-available/sfp.conf
RUN a2enconf sfp

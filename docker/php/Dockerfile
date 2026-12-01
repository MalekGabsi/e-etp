# Image de développement du back : PHP 8.3 (comme Sanomoov) + Composer + extensions MariaDB.
FROM php:8.3-cli

RUN apt-get update \
 && apt-get install -y --no-install-recommends git unzip libicu-dev libzip-dev \
 && docker-php-ext-install pdo_mysql intl zip opcache \
 && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY entrypoint.sh /usr/local/bin/etp-entrypoint
RUN chmod 755 /usr/local/bin/etp-entrypoint

WORKDIR /app
ENV HOME=/tmp COMPOSER_HOME=/tmp/composer PHP_CLI_SERVER_WORKERS=4
EXPOSE 8000
CMD ["etp-entrypoint"]

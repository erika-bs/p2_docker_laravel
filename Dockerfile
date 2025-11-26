FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    unzip \
    curl \
    git \
    && docker-php-ext-install pdo_mysql

RUN curl -sS https://getcomposer.org/installer | php \
    && mv composer.phar /usr/local/bin/composer

WORKDIR /var/www/html
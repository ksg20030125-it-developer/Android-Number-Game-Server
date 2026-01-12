FROM php:7.0.4-fpm

RUN apt-get update && apt-get install -y libmcrypt-dev \
    mysql-client --no-install-recommends \
    && docker-php-ext-install mcrypt pdo_mysql

RUN curl -sL https://deb.nodesource.com/setup_8.x  | bash -s arg1 arg2
RUN apt-get install -y nodejs libpng-dev
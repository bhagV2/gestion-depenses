FROM php:8.4-apache

RUN docker-php-ext-install pdo_mysql

COPY . /var/www/html/
WORKDIR /var/www/html

RUN a2enmod rewrite

EXPOSE 80

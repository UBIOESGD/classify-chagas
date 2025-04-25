FROM php:8.2-apache

COPY . /var/www/html/
COPY custom.ini /usr/local/etc/php/conf.d/

EXPOSE 5550

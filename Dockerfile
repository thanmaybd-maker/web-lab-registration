# PHP with Apache server
FROM php:8.4-apache

COPY public/ /var/www/html/

# Render uses port 10000
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf
RUN sed -i 's/:80>/:10000>/' /etc/apache2/sites-available/000-default.conf
RUN cp /usr/local/etc/php/php.ini-production /usr/local/etc/php/php.ini

FROM php:8.2-apache

WORKDIR /var/www/html
COPY index.php config.php /var/www/html/

EXPOSE 80

FROM php:8.2-apache

RUN docker-php-ext-install pdo pdo_mysql mysqli

COPY . /var/www/html/

RUN mkdir -p /var/www/html/assets/uploads/products
RUN chown -R www-data:www-data /var/www/html/assets

EXPOSE 80

# use php 8.2 FPM (FastCGI Process Manager)
FROM php:8.2-fpm

# install system dependencies + mysqli for PHP to connect to MYSQL
RUN apt-get update && apt-get install -y unzip curl git \
    && docker-php-ext-install mysqli

# add composer
COPY --from=composer/composer:latest-bin /composer /usr/local/bin/composer

# set working directory to default web root used by Nginx and PHP-FPM
WORKDIR /var/www/html/

# copies contents of local "website/" folder into the web root (/var/www/html/) inside container
COPY website/ /var/www/html/

# give PHP-FPM (www-data) write access only to upload folders
RUN chown -R www-data:www-data /var/www/html/assets/profilepic \
    /var/www/html/assets/productpic
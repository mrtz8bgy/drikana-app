FROM php:8.3-apache
RUN apt-get update && apt-get install -y git unzip libzip-dev libpng-dev && docker-php-ext-install pdo_mysql bcmath zip gd
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install --no-interaction
EXPOSE 8000
CMD ["php","artisan","serve","--host=0.0.0.0","--port=8000"]

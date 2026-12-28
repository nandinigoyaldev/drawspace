FROM php:8.3-apache
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

RUN apt-get update && apt-get install -y libpq-dev && docker-php-ext-install pdo_pgsql && \
    a2enmod rewrite headers setenvif

WORKDIR /var/www/html
COPY public/ /var/www/html/
COPY src/ /var/www/html/src/
COPY composer.json /var/www/html/composer.json

RUN composer install --no-dev --optimize-autoloader --working-dir=/var/www/html

RUN printf '%s\n' \
    '<VirtualHost *:80>' \
    'DocumentRoot /var/www/html' \
    'SetEnvIf Authorization "(.+)" HTTP_AUTHORIZATION=$1' \
    '<Directory /var/www/html>' \
    'AllowOverride All' \
    'Require all granted' \
    'FallbackResource /index.php' \
    '</Directory>' \
    '</VirtualHost>' \
    > /etc/apache2/sites-available/000-default.conf

EXPOSE 80

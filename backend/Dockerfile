FROM php:8.3-apache

RUN apt-get update && apt-get install -y libpq-dev && docker-php-ext-install pdo_pgsql && \
    a2enmod rewrite headers

WORKDIR /var/www/html
COPY public/ /var/www/html/
COPY src/ /var/www/html/src/
COPY composer.json /var/www/html/composer.json

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer && \
    composer install --no-dev --optimize-autoloader --working-dir=/var/www/html

RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html|g' /etc/apache2/sites-available/000-default.conf && \
    printf "<VirtualHost *:80>\nDocumentRoot /var/www/html\n<Directory /var/www/html>\nAllowOverride All\nRequire all granted\nFallbackResource /index.php\n</Directory>\n</VirtualHost>\n" > /etc/apache2/sites-available/000-default.conf

EXPOSE 80

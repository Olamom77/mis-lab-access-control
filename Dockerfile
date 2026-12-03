FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && sed -i 's/Listen 80/Listen 8080/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \\*:80>/<VirtualHost *:8080>/' /etc/apache2/sites-available/000-default.conf

ENV PORT=8080
WORKDIR /var/www/html
COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html

CMD ["bash", "-c", "sed -i \"s/Listen 8080/Listen ${PORT:-8080}/\" /etc/apache2/ports.conf && sed -i \"s/:8080>/: ${PORT:-8080}>/\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]

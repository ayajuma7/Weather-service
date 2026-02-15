FROM php:8.2-apache

WORKDIR /var/www/html

COPY src/ /var/www/html/

RUN docker-php-ext-install pdo pdo_mysql && \
    docker-php-ext-enable pdo_mysql

RUN chown -R www-data:www-data /var/www/html/ && \
    chmod -R 755 /var/www/html/

EXPOSE 80

CMD ["apache2-foreground"]
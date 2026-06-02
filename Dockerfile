FROM php:8.3-apache

ENV COMPOSER_ALLOW_SUPERUSER=1

RUN docker-php-ext-install pdo_mysql

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . /var/www/html/
COPY render/start-apache.sh /usr/local/bin/start-apache.sh

RUN chown -R www-data:www-data /var/www/html/uploads \
    && chmod +x /usr/local/bin/start-apache.sh \
    && composer install --no-dev --optimize-autoloader --no-interaction --working-dir=/var/www/html \
    && a2enmod rewrite headers

EXPOSE 10000

CMD ["start-apache.sh"]

# Imagen para desplegar LucidDream en Railway (PHP 8.4 + Apache).
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader --ignore-platform-req=ext-mysqli

FROM php:8.4-apache
RUN docker-php-ext-install mysqli \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && a2enmod remoteip headers

COPY docker/apache.conf /etc/apache2/conf-enabled/luciddream.conf
COPY docker/entrypoint.sh /usr/local/bin/luciddream-entrypoint
WORKDIR /var/www/html
COPY --chown=www-data:www-data . .
COPY --from=vendor --chown=www-data:www-data /app/vendor ./vendor
RUN chmod +x /usr/local/bin/luciddream-entrypoint

ENV PORT=8080
EXPOSE 8080
ENTRYPOINT ["luciddream-entrypoint"]
CMD ["apache2-foreground"]

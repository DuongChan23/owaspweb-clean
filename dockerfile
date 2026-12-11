FROM php:8.3-apache

RUN docker-php-ext-install mysqli pdo_mysql \
    && a2enmod headers

COPY owaspweb/ /var/www/html/
WORKDIR /var/www/html/

# Application source is mounted read-only by Compose; Apache only needs read access.
RUN chown -R root:root /var/www/html \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \;

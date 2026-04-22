# Use official PHP image with Apache
FROM php:8.1-apache

# Enable Apache rewrite module
RUN a2enmod rewrite

# ✅ Install mysqli extension
RUN docker-php-ext-install mysqli

# Copy vulnerable site into web root
COPY owaspweb/ /var/www/html/

# Set working directory
WORKDIR /var/www/html/

# Set file permissions
RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 755 /var/www/html

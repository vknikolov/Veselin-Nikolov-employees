# Use an official PHP 8.2 image with an Apache web server
FROM php:8.2-apache

# Set the working directory inside the container
WORKDIR /var/www/html

# Copy all project files from the host to the container's working directory
COPY . .

# Set the Apache document root to our public directory
RUN sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf
RUN a2enmod rewrite

# Expose port 80
EXPOSE 80
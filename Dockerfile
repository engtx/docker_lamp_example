FROM php:8-apache

# Install system dependencies, MySQL client, and common PHP extensions
RUN apt-get update && apt-get install -y \
    wget \
    zip \
    unzip \
    mariadb-client \
    git \
    && rm -rf /var/lib/apt/lists/*

# Install useful PHP extensions (adjust as needed for your application)
# The docker-php-ext-install command automates much of the process

# RUN php -m

#RUN docker-php-ext-install pdo pdo_mysql mysqli opcache
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Enable Apache rewrite module (useful for URL rewriting)
RUN a2enmod rewrite

# Copy application source code into the container's web root
# Make sure your application files are in the same directory as the Dockerfile
COPY ./src/ /var/www/html/
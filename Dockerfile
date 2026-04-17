# Use official PHP Apache image
FROM php:8.2-apache

# Install system packages and extensions
RUN apt-get update && apt-get install -y \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
  && docker-php-ext-configure gd --with-jpeg \
  && docker-php-ext-install -j$(nproc) gd mysqli pdo pdo_mysql zip xml mbstring

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html

# Copy project into container (docker-compose mounts volume in development)
# Expose port 80 (handled by Apache)

# Use non-root user? keep default

CMD ["apache2-foreground"]

FROM php:8.3-apache

# Install system dependencies and PHP extensions needed for MySQL & PHPMailer
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libzip-dev \
  && docker-php-ext-install pdo_mysql mysqli \
  && a2enmod rewrite headers \
  && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP dependencies first for better layer caching
COPY composer.json ./
RUN composer config --global audit.block-insecure false \
  && composer install --no-dev --no-interaction --optimize-autoloader

# Copy application files
COPY . .

# Allow .htaccess overrides
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Bind Apache to the platform-assigned $PORT (Render / Railway)
CMD ["sh", "-c", "PORT=${PORT:-8080}; sed -i \"s/Listen 80/Listen ${PORT}/g\" /etc/apache2/ports.conf && sed -i \"s/:80>/:${PORT}>/g\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]

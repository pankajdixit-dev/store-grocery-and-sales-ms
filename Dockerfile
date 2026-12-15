FROM php:8.2-apache

# Install required system packages and PHP extension libraries
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) mysqli pdo_mysql gd zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Set working directory
WORKDIR /var/www/html

# Copy project files
COPY . /var/www/html/

# Copy startup script and set execution permissions
COPY start.sh /usr/local/bin/start.sh
RUN tr -d '\r' < /usr/local/bin/start.sh > /usr/local/bin/start_clean.sh \
    && mv /usr/local/bin/start_clean.sh /usr/local/bin/start.sh \
    && chmod +x /usr/local/bin/start.sh

# Configure file permissions
RUN chown -R www-data:www-data /var/www/html

# Default port
EXPOSE 10000

CMD ["/usr/local/bin/start.sh"]

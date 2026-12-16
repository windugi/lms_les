FROM php:8.3-apache

# Install dependensi sistem & ekstensi PHP untuk Laravel 8 + MySQL
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Install Node.js 20.x untuk compile Laravel Mix 6
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Salin seluruh kode aplikasi
COPY . .

# Install dependensi PHP production
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Compile aset frontend Laravel Mix 6
RUN if [ -f package-lock.json ]; then npm ci; else npm install; fi \
    && npm run prod \
    && rm -rf node_modules

# Arahkan DocumentRoot Apache ke /var/www/html/public dan aktifkan .htaccess
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Atur permission storage & bootstrap/cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Script start: sesuaikan PORT Render, jalankan migrate + seed, lalu jalankan Apache
RUN printf '#!/bin/sh\nset -e\nPORT=${PORT:-80}\nsed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf\nsed -ri "s/:80>/:${PORT}>/" /etc/apache2/sites-available/*.conf\nphp artisan config:clear\nphp artisan migrate --force --seed\nexec apache2-foreground\n' > /usr/local/bin/start-app.sh \
    && chmod +x /usr/local/bin/start-app.sh

CMD ["/usr/local/bin/start-app.sh"]

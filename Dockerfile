FROM php:8.4-fpm

# Set working directory
WORKDIR /var/www/app

# Install system dependencies (Dibersihkan dari library image optimizer yang berat)
RUN apt-get update && apt-get install -y \
    build-essential \
    curl \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    locales

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
# (pdo_mysql & mbstring wajib. 'pcntl' wajib untuk optimasi Queue worker, 'zip' wajib untuk Excel Export/Import)
RUN docker-php-ext-install pdo_mysql mbstring pcntl bcmath zip

# Install Composer (Tetap disediakan jika butuh menjalankan artisan/composer spesifik dari dalam container)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy seluruh file dari host (TERMASUK folder vendor dan node_modules yang sudah ada di host)
COPY . /var/www/app

# Set proper permissions
RUN chown -R www-data:www-data /var/www/app \
    && chmod -R 775 /var/www/app/storage \
    && chmod -R 775 /var/www/app/bootstrap/cache

# Expose port 9000 for PHP-FPM
EXPOSE 9000

CMD ["php-fpm"]

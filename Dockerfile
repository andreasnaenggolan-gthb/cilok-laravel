FROM php:8.4-cli

# Install dependensi sistem, ekstensi PHP untuk Laravel & SQLite, serta Node.js untuk build Vite
RUN apt-get update && apt-get install -y \
    git unzip curl libsqlite3-dev libzip-dev libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo pdo_sqlite mbstring zip exif pcntl bcmath gd \
    && curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y nodejs \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Install package PHP & build aset Vite
RUN composer install --no-dev --optimize-autoloader \
    && npm install \
    && npm run build

# Siapkan database SQLite & izin folder storage
RUN mkdir -p database \
    && touch database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

EXPOSE 8080

# Jalankan migrasi otomatis lalu jalankan server Laravel pada port Render
CMD php artisan migrate --force && php artisan db:seed --force && (php artisan storage:link --force || true) && php artisan config:cache && php artisan route:cache && php artisan view:cache && php -S 0.0.0.0:${PORT:-8080} -t public
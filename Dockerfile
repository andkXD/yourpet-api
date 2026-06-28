FROM php:8.3-cli

# Install dependencies sistem + ekstensi PHP yang dibutuhkan Laravel + SQLite + Postgres
RUN apt-get update && apt-get install -y \
    git unzip zip libzip-dev libsqlite3-dev libpq-dev \
    && docker-php-ext-install pdo pdo_sqlite pdo_pgsql zip \
    && rm -rf /var/lib/apt/lists/*

# Pasang Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Install dependency PHP (production, tanpa dev tools)
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Siapin file SQLite (cuma kepake kalau DB_CONNECTION=sqlite) & permission storage
RUN mkdir -p database && touch database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

EXPOSE 8080

# Setiap container nyala: migrate dulu, seed (aman di-run berkali2 karena pakai firstOrCreate),
# baru jalanin server. Render kasih env PORT otomatis, kita pakai itu.
CMD php artisan config:clear && \
    php artisan migrate --force && \
    php artisan db:seed --force && \
    php artisan serve --host=0.0.0.0 --port=${PORT:-8080}

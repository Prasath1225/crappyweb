#!/bin/bash
set -e

cd /var/www

# Create .env from example if missing
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Generate app key if not set
if [ -z "$APP_KEY" ] || grep -q "APP_KEY=$" .env; then
    php artisan key:generate --force
fi

# Wait for DB then run migrations + seed
php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction

# Fix permissions after bind mount overwrites image ownership
chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

# Clear & cache config
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"

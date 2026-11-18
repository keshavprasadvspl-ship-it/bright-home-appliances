#!/usr/bin/env bash
set -e

echo "==> Installing production PHP dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "==> Generating APP_KEY if missing..."
if grep -q "^APP_KEY=$" .env; then
    php artisan key:generate --force
fi

echo "==> Running database migrations..."
php artisan migrate --force

echo "==> Ensuring storage & upload permissions..."
chmod -R 775 storage bootstrap/cache public/images

echo "==> Optimizing Laravel caches..."
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Deployment complete!"

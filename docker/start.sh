#!/usr/bin/env sh
set -e

PORT="${PORT:-10000}"

# Update Apache listening port to match Render's dynamic PORT
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost \*:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure SQLite directory exists if ever used as fallback
mkdir -p database storage/app/private/avatars storage/app/private/workspace storage/app/private/assistant
chown -R www-data:www-data storage bootstrap/cache || true

# Refresh caches using runtime environment variables
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run database migrations and idempotent admin/quotes seeder
php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction

exec apache2-foreground

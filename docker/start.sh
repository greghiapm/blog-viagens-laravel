#!/bin/sh
set -e
export PORT="${PORT:-10000}"
export APP_URL="${APP_URL:-${RENDER_EXTERNAL_URL:-http://localhost:$PORT}}"

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
php artisan blog:demo-datas
php artisan blog:admin
chown -R www-data:www-data storage bootstrap/cache database

exec apache2-foreground

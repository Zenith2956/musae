#!/bin/sh
set -e

php artisan config:cache
php artisan view:cache
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link || true

exec frankenphp php-server --root /app/public --listen ":${PORT:-10000}"

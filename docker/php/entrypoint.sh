#!/bin/sh
set -eu

mkdir -p \
    storage/app \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs

touch "${DB_DATABASE:-/var/www/html/storage/app/database.sqlite}"
chown -R www-data:www-data storage bootstrap/cache

php artisan package:discover --ansi
php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction
php artisan view:clear

exec "$@"

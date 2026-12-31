#!/bin/sh
set -e
cd /var/www/html

# Storage volumes start empty or root-owned: create the folders Laravel needs.
mkdir -p storage/app/public storage/app/private storage/app/temp \
    storage/framework/cache/data storage/framework/sessions storage/framework/views \
    storage/logs public/uploads public/projects

[ -L public/storage ] || php artisan storage:link
php artisan config:cache

chown -R www-data:www-data storage bootstrap/cache public/uploads public/projects

exec /usr/bin/supervisord -c /etc/supervisor/supervisord.conf -n

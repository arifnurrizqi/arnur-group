#!/bin/sh
set -eu
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views     storage/app/public storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
# FPM master uses the official image defaults and drops workers to www-data.
if [ "$1" = "php-fpm" ]; then
    exec "$@"
fi
exec gosu www-data "$@"

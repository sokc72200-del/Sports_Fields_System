#!/bin/bash
set -e

composer install

if [ ! -f .env ]; then
    cp .env.example .env
fi

if ! grep -q '^APP_KEY=[^[:space:]]' .env; then
    php artisan key:generate --force
fi

until mysqladmin --skip-ssl ping -h "$DB_HOST" -u"$DB_USERNAME" -p"$DB_PASSWORD" --silent; do
    echo "Waiting for MySQL..."
    sleep 2
done

php artisan migrate --force

if [ ! -L public/storage ]; then
    php artisan storage:link
fi

exec supervisord -c /etc/supervisor/conf.d/supervisord.development.conf

#!/bin/bash
set -e

composer_manifest_hash=$(sha256sum composer.json composer.lock | sha256sum | cut -d ' ' -f 1)
composer_manifest_hash_file=vendor/.composer-manifest-hash

if [ ! -f vendor/autoload.php ] || [ ! -f "$composer_manifest_hash_file" ] || [ "$(cat "$composer_manifest_hash_file")" != "$composer_manifest_hash" ]; then
    composer install --no-interaction --prefer-dist
    printf '%s\n' "$composer_manifest_hash" > "$composer_manifest_hash_file"
fi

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

mkdir -p /opt/frankenphp
if [ ! -f config/octane.php ] || [ ! -f public/frankenphp-worker.php ] || [ ! -x /opt/frankenphp/frankenphp ]; then
    php artisan octane:install --server=frankenphp --no-interaction
    if [ -f frankenphp ]; then
        mv frankenphp /opt/frankenphp/frankenphp
    fi
fi

exec supervisord -c /etc/supervisor/conf.d/supervisord.development.conf

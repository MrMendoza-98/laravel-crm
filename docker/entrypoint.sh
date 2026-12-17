#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

mkdir -p bootstrap/cache \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs

chown -R www-data:www-data bootstrap/cache public storage

if [ "${1:-}" = "supervisord" ]; then
    echo "[entrypoint] Waiting for MariaDB and Redis..."
    php /usr/local/bin/wait-for.php

    if php /usr/local/bin/is-installed.php; then
        echo "[entrypoint] Krayin CRM is already installed; skipping installer."
    else
        echo "[entrypoint] Running first-time installation..."

        php artisan migrate:fresh --force --no-interaction
        php /usr/local/bin/seed.php

        php artisan vendor:publish \
            --provider="Webkul\\Core\\Providers\\CoreServiceProvider" \
            --force \
            --no-interaction

        if [ ! -e public/storage ]; then
            php artisan storage:link --no-interaction
        fi
        php artisan optimize:clear

        php /usr/local/bin/install.php
    fi

    php artisan optimize:clear
fi

exec "$@"

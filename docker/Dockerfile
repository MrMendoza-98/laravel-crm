FROM php:8.3-fpm-bookworm

ENV DEBIAN_FRONTEND=noninteractive \
    COMPOSER_ALLOW_SUPERUSER=1 \
    COMPOSER_MEMORY_LIMIT=-1

RUN apt-get update \
 && apt-get install -y --no-install-recommends \
      ca-certificates \
      curl \
      git \
      unzip \
      libcurl4-openssl-dev \
      libfreetype6-dev \
      libicu-dev \
      libjpeg62-turbo-dev \
      libonig-dev \
      libpng-dev \
      libxml2-dev \
      libzip-dev \
      nginx \
      supervisor \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install -j"$(nproc)" \
      bcmath \
      calendar \
      exif \
      gd \
      intl \
      pcntl \
      pdo_mysql \
      sockets \
      sysvsem \
      zip \
 && pecl install redis \
 && docker-php-ext-enable redis \
 && apt-get clean \
 && rm -rf /var/lib/apt/lists/* /tmp/pear

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-krayin.ini
COPY docker/php/www.conf /usr/local/etc/php-fpm.d/www.conf

COPY . .

RUN mkdir -p bootstrap/cache \
      storage/app/public \
      storage/framework/cache/data \
      storage/framework/sessions \
      storage/framework/views \
      storage/logs \
 && chown -R www-data:www-data bootstrap/cache public storage \
 && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
 && php artisan storage:link \
 && chown -R www-data:www-data bootstrap/cache public storage

COPY docker/nginx/default.conf /etc/nginx/sites-available/default
COPY docker/supervisord.conf /etc/supervisor/conf.d/krayin.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
COPY docker/wait-for.php /usr/local/bin/wait-for.php
COPY docker/is-installed.php /usr/local/bin/is-installed.php
COPY docker/seed.php /usr/local/bin/seed.php
COPY docker/install.php /usr/local/bin/install.php

RUN chmod +x /usr/local/bin/entrypoint.sh \
 && ln -sf /etc/nginx/sites-available/default /etc/nginx/sites-enabled/default

EXPOSE 80 8080

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["supervisord", "-c", "/etc/supervisor/conf.d/krayin.conf", "-n"]

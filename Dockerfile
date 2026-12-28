# syntax=docker/dockerfile:1

FROM php:8.3-apache-bookworm AS php-runtime
RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends ca-certificates libpq5 libzip4 libicu72 libpq-dev libzip-dev libicu-dev; \
    docker-php-ext-install -j2 pdo_pgsql zip intl opcache; \
    apt-get purge -y --auto-remove libpq-dev libzip-dev libicu-dev; \
    rm -rf /var/lib/apt/lists/*; \
    php -r 'exit(extension_loaded("pdo_pgsql") ? 0 : 1);'; \
    a2enmod rewrite

FROM php-runtime AS vendor
WORKDIR /app
ENV COMPOSER_ALLOW_SUPERUSER=1
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --no-scripts --no-autoloader
COPY artisan ./
COPY app/ app/
COPY bootstrap/ bootstrap/
COPY config/ config/
COPY database/ database/
COPY routes/ routes/
RUN mkdir -p bootstrap/cache \
    && composer dump-autoload --no-dev --optimize --strict-psr \
    && composer check-platform-reqs --no-dev

FROM node:22-bookworm-slim AS vite
WORKDIR /build
COPY package.json package-lock.json ./
RUN npm ci --include=dev --no-audit --no-fund
COPY vite.config.js ./
COPY resources/ resources/
COPY public/ public/
COPY --from=vendor /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views/ vendor/laravel/framework/src/Illuminate/Pagination/resources/views/
RUN npm run build && test -s public/build/manifest.json

FROM php-runtime
WORKDIR /var/www/html
ENV APP_ENV=production \
    APP_DEBUG=false \
    DB_CONNECTION=pgsql \
    DB_SSLMODE=require \
    SESSION_SECURE_COOKIE=true \
    LOG_CHANNEL=stderr \
    PORT=10000
COPY --from=vendor /app/ ./
COPY resources/ resources/
COPY public/ public/
COPY --from=vite /build/public/build/ public/build/
COPY deploy/render/ deploy/render/
COPY deploy/render/apache.conf /etc/apache2/sites-available/000-default.conf
COPY deploy/render/ports.conf /etc/apache2/ports.conf
COPY deploy/render/php.ini /usr/local/etc/php/conf.d/zz-sipgar.ini
RUN mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
    && ln -s ../storage/app/public public/storage \
    && chown -R www-data:www-data storage bootstrap/cache
EXPOSE 10000
CMD ["sh", "deploy/render/start.sh"]

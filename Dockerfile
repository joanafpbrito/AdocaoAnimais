#dockerfile:1

#base
FROM php:8.3-fpm-alpine AS base
FROM base AS vendor
RUN install-php-extensions pdo_mysql bcmath gd intl zip exif opcache
WORKDIR /var/www/html

#vendor
FROM base AS vendor
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-scripts --no-interaction

#app
FROM base AS app
ARG APP_VERSION=v1.0
ENV APP_VERSION=$APP_VERSION
COPY --from=vendor --chown=www-data:www-data /var/www/html /var/www/html
RUN mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache
USER www-data
EXPOSE 9000

#web
FROM nginxinc/nginx-unprivileged:alpine AS web
COPY docker/nginx.conf /etc/nginx/conf.d/default.conf
COPY --from=app /var/www/html/public /var/www/html/public

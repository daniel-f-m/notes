# ---- PHP dependencies ----
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./

RUN composer install --no-interaction --prefer-dist --no-scripts --no-autoloader

# ---- Application ----
FROM php:8.4-cli AS app

RUN docker-php-ext-install pdo_mysql

RUN useradd --create-home --uid 1000 app

COPY --from=vendor /usr/bin/composer /usr/local/bin/composer
COPY docker/entrypoint.sh /usr/local/bin/app-entrypoint
RUN chmod +x /usr/local/bin/app-entrypoint

WORKDIR /var/www/html

COPY --chown=app:app . .
COPY --from=vendor --chown=app:app /app/vendor ./vendor

USER app

# Bake a .env with an app key so the image also works standalone,
# e.g. `docker run <image> php artisan test` without compose.
RUN composer dump-autoload --optimize --no-interaction \
    && cp .env.example .env \
    && php artisan key:generate --force

EXPOSE 8000

ENTRYPOINT ["app-entrypoint"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]

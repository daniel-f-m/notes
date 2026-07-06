#!/bin/sh
set -e

if [ ! -f .env ]; then
    cp .env.example .env
fi

# `artisan serve` only passes a fixed allowlist of environment variables
# through to its workers, so container env (e.g. from docker compose) is
# materialized into .env — CLI and HTTP share the exact same configuration.
set_env() {
    [ -n "$2" ] || return 0
    grep -v "^$1=" .env > .env.tmp || true
    printf '%s=%s\n' "$1" "$2" >> .env.tmp
    mv .env.tmp .env
}

set_env APP_URL "${APP_URL:-}"
set_env DB_CONNECTION "${DB_CONNECTION:-}"
set_env DB_HOST "${DB_HOST:-}"
set_env DB_PORT "${DB_PORT:-}"
set_env DB_DATABASE "${DB_DATABASE:-}"
set_env DB_USERNAME "${DB_USERNAME:-}"
set_env DB_PASSWORD "${DB_PASSWORD:-}"

if ! grep -q '^APP_KEY=..*' .env; then
    php artisan key:generate --force
fi

effective_db="$(grep '^DB_CONNECTION=' .env | tail -1 | cut -d= -f2)"
if [ "${effective_db:-sqlite}" = "sqlite" ] && [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
fi

echo "Running migrations (waiting for the database if needed)..."
tries=0
until php artisan migrate --force; do
    tries=$((tries + 1))
    if [ "$tries" -ge 30 ]; then
        echo "Database did not become ready in time." >&2
        exit 1
    fi
    sleep 2
done

# Seeders are idempotent, so seeding on every boot is safe.
php artisan db:seed --force

exec "$@"

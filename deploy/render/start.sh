#!/bin/sh
set -eu

PORT=${PORT:-10000}
case "$PORT" in
    *[!0-9]*|??????*) echo "PORT harus berupa angka 1-65535." >&2; exit 1 ;;
esac
if [ "$PORT" -lt 1 ] || [ "$PORT" -gt 65535 ]; then
    echo "PORT berada di luar rentang 1-65535." >&2
    exit 1
fi
export PORT

if [ -z "${APP_KEY:-}" ] || [ -z "${DB_URL:-${DATABASE_URL:-}}" ]; then
    echo "APP_KEY dan DB_URL (atau DATABASE_URL) harus tersedia di environment." >&2
    exit 1
fi

if [ "${APP_ENV:-production}" != production ] || [ "${APP_DEBUG:-false}" != false ]; then
    echo "Gunakan APP_ENV=production dan APP_DEBUG=false di Render." >&2
    exit 1
fi

apache2ctl configtest
runuser -u www-data -- php artisan config:cache --no-interaction

case "${RENDER_RUN_MIGRATIONS:-true}" in
    true) runuser -u www-data -- php deploy/render/migrate.php ;;
    false) echo "Migrasi startup dilewati karena RENDER_RUN_MIGRATIONS=false." ;;
    *) echo "RENDER_RUN_MIGRATIONS harus true atau false." >&2; exit 1 ;;
esac

exec apache2-foreground

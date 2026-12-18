#!/bin/sh
set -e

# Wait for the database instead of sleeping a fixed time.
i=0
until php -r 'try { new PDO(sprintf("mysql:host=%s;port=%s;dbname=%s", getenv("DB_HOST"), getenv("DB_PORT") ?: 3306, getenv("DB_DATABASE")), getenv("DB_USERNAME"), getenv("DB_PASSWORD")); } catch (Throwable $e) { exit(1); }' 2>/dev/null; do
  i=$((i+1)); [ "$i" -ge 30 ] && echo "Database unreachable" && exit 1
  sleep 2
done

[ -z "$APP_KEY" ] && [ ! -s .env ] && echo "APP_KEY is not set" && exit 1

# Migrate only. Seeding (demo accounts with known passwords) is opt-in.
php artisan migrate --force
[ "$RUN_SEEDERS" = "true" ] && php artisan db:seed --force
php artisan storage:link 2>/dev/null || true

if [ "$APP_ENV" = "production" ]; then
  php artisan optimize
fi

php artisan rizq:check || echo "Global check reported failures (see above)"

exec php artisan serve --host 0.0.0.0

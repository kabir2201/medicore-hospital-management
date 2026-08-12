#!/usr/bin/env bash
set -e

echo "MediCore deploy: starting..."

# Safety net — normally APP_KEY is set as a Render environment variable instead
if [ -z "$APP_KEY" ]; then
  echo "No APP_KEY set, generating one..."
  php artisan key:generate --force
fi

echo "Caching config..."
php artisan config:cache

echo "Caching routes..."
php artisan route:cache

echo "Linking storage..."
php artisan storage:link || true

echo "Running migrations..."
php artisan migrate --force

echo "MediCore deploy: done."

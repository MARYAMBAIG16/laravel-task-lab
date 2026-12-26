#!/bin/bash
# Copies the tested code to the web folder and updates the live application
set -euo pipefail
DEPLOY_DIR=${DEPLOY_DIR:-/var/www/task-manager}
echo "===== Deploying to $DEPLOY_DIR ====="
[ -f "$DEPLOY_DIR/.env" ] || { echo "Run deploy/prepare-server.sh first"; exit 1; }

rsync -rlt --delete \
  --exclude='/.env' --exclude='/.git/' --exclude='/vendor/' \
  --exclude='/storage/' --exclude='/bootstrap/cache/' \
  ./ "$DEPLOY_DIR/"

cd "$DEPLOY_DIR"
composer install --no-dev --no-interaction --prefer-dist --no-progress --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "===== Checking the live website ====="
sleep 3
curl -fsS -o /dev/null -w "HTTP status: %{http_code}\n" http://127.0.0.1/tasks
echo "===== Deployment completed ====="

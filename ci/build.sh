#!/bin/bash
# Installs the PHP packages and prepares the settings for testing
set -euo pipefail
echo "===== Checking PHP and Composer ====="
php -v
composer --version
echo "===== Installing dependencies ====="
composer install --no-interaction --prefer-dist --no-progress
[ -f .env ] || cp .env.example .env
grep -q '^APP_KEY=base64' .env || php artisan key:generate
echo "===== Build completed ====="

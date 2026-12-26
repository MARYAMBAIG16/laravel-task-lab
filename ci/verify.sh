#!/bin/bash
# Checks that the application is ready to be deployed
set -euo pipefail
echo "===== Verifying deployment workspace ====="
pwd
php artisan --version
php artisan route:list --path=tasks
echo "===== Deployment prerequisites verified ====="

#!/bin/bash
# Runs the automated tests against a temporary SQLite database in memory
set -euo pipefail
echo "===== Running Laravel tests ====="
if [ -t 1 ]; then
  php artisan test                  # terminal
else
  php artisan test --colors=never   # Jenkins log without colour codes
fi
echo "===== All tests passed ====="

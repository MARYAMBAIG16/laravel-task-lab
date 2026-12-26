#!/bin/bash
# Prepares the web server once: database, web folder, settings and Nginx site.
# Run with: sudo bash deploy/prepare-server.sh
set -euo pipefail
APP_DIR=/var/www/task-manager
[ "$(id -u)" -eq 0 ] || { echo "Please run with sudo"; exit 1; }

echo "===== 1. Web folder ====="
install -d -o jenkins -g www-data -m 2775 "$APP_DIR" "$APP_DIR"/storage "$APP_DIR"/storage/app \
  "$APP_DIR"/storage/framework "$APP_DIR"/storage/framework/{cache,sessions,views} \
  "$APP_DIR"/storage/framework/cache/data "$APP_DIR"/storage/logs "$APP_DIR"/bootstrap "$APP_DIR"/bootstrap/cache

echo "===== 2. Database and settings ====="
if [ ! -f "$APP_DIR/.env" ]; then
  DB_PASSWORD=$(openssl rand -hex 24)
  mysql <<SQL
CREATE DATABASE IF NOT EXISTS task_manager;
CREATE USER IF NOT EXISTS 'task_app'@'localhost';
ALTER USER 'task_app'@'localhost' IDENTIFIED BY '$DB_PASSWORD';
GRANT ALL PRIVILEGES ON task_manager.* TO 'task_app'@'localhost';
SQL
  cat > "$APP_DIR/.env" <<ENV
APP_NAME="Lab Task Manager"
APP_ENV=production
APP_KEY=base64:$(openssl rand -base64 32)
APP_DEBUG=false
LOG_CHANNEL=errorlog
DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=task_manager
DB_USERNAME=task_app
DB_PASSWORD=$DB_PASSWORD
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
ENV
  chown jenkins:www-data "$APP_DIR/.env"
  chmod 640 "$APP_DIR/.env"
  echo "Database task_manager and .env created"
else
  echo ".env already exists, nothing changed"
fi

echo "===== 3. Nginx site ====="
SOCKET=$(ls /run/php/php[0-9]*-fpm.sock | sort -V | tail -1)
cat > /etc/nginx/sites-available/task-manager <<NGINX
server {
    listen 80 default_server;
    server_name _;
    root $APP_DIR/public;
    index index.php;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location ~ \.php\$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME \$document_root\$fastcgi_script_name;
        fastcgi_pass unix:$SOCKET;
    }

    location ~ /\. {
        deny all;
    }
}
NGINX
ln -sfn /etc/nginx/sites-available/task-manager /etc/nginx/sites-enabled/task-manager
rm -f /etc/nginx/sites-enabled/default
nginx -t
systemctl reload nginx

echo "===== Server is ready for the first deployment ====="

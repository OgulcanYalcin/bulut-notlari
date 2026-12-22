#!/usr/bin/env bash
# GCP Compute Engine (Ubuntu 24.04) üzerinde Laravel kurulum scripti.
# Kullanım (sunucuda, SSH ile bağlandıktan sonra):
#   curl -fsSL https://raw.githubusercontent.com/KULLANICI_ADI/REPO_ADI/main/deploy/gcp-kurulum.sh -o kurulum.sh
#   bash kurulum.sh https://github.com/KULLANICI_ADI/REPO_ADI.git
set -euo pipefail

REPO_URL="${1:?Kullanim: bash kurulum.sh <github-repo-url>}"
APP_DIR=/var/www/bulut-notlari

echo "==> 1/6 Swap alanı (e2-micro'da 1 GB RAM var; composer için 1 GB swap ekleniyor)"
if ! swapon --show | grep -q /swapfile; then
  sudo fallocate -l 1G /swapfile && sudo chmod 600 /swapfile
  sudo mkswap /swapfile && sudo swapon /swapfile
  echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab >/dev/null
fi

echo "==> 2/6 Paketler: Nginx, PHP 8.3 ve eklentileri, Git, unzip"
sudo apt-get update -y
sudo apt-get install -y nginx git unzip curl \
  php8.3-fpm php8.3-cli php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip php8.3-sqlite3 php8.3-bcmath php8.3-intl

echo "==> 3/6 Composer"
if ! command -v composer >/dev/null; then
  curl -fsSL https://getcomposer.org/installer -o /tmp/composer-setup.php
  sudo php /tmp/composer-setup.php --install-dir=/usr/local/bin --filename=composer
fi

echo "==> 4/6 Projeyi GitHub'dan çek ve bağımlılıkları kur"
sudo rm -rf "$APP_DIR"
sudo git clone "$REPO_URL" "$APP_DIR"
sudo chown -R "$USER":www-data "$APP_DIR"
cd "$APP_DIR"
composer install --no-dev --optimize-autoloader --no-interaction

echo "==> 5/6 Ortam ayarları (.env): production, APP_DEBUG kapalı"
cp .env.example .env
EXTERNAL_IP=$(curl -s -H "Metadata-Flavor: Google" http://metadata.google.internal/computeMetadata/v1/instance/network-interfaces/0/access-configs/0/external-ip || echo localhost)
sed -i "s|^APP_ENV=.*|APP_ENV=production|; s|^APP_DEBUG=.*|APP_DEBUG=false|; s|^APP_URL=.*|APP_URL=http://$EXTERNAL_IP|" .env
php artisan key:generate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

echo "==> 6/6 Nginx: belge kökü Laravel public dizini"
sudo tee /etc/nginx/sites-available/bulut-notlari >/dev/null <<NGINX
server {
    listen 80 default_server;
    server_name _;
    root $APP_DIR/public;
    index index.php;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location ~ \.php\$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
NGINX
sudo ln -sf /etc/nginx/sites-available/bulut-notlari /etc/nginx/sites-enabled/bulut-notlari
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl reload nginx

echo ""
echo "Kurulum bitti. Tarayıcıda aç:  http://$EXTERNAL_IP"
echo "API testi:                     http://$EXTERNAL_IP/api/durum"

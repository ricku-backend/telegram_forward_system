#!/bin/bash
set -e

echo "Building frontend assets..."
npm run build

echo "Clearing caches before zip..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

echo "Installing production dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "Zipping project..."
cd ~/Laravel/telegram-forward-system
rm -f ~/Laravel/telegram-forward-system-deploy.zip
zip -6 -r ~/Laravel/telegram-forward-system-deploy.zip . \
  --exclude ".env" \
  --exclude "node_modules/*" \
  --exclude ".git/*" \
  --exclude "storage/logs/*" \
  --exclude "storage/framework/cache/*" \
  --exclude "storage/framework/sessions/*" \
  --exclude "storage/framework/views/*" \
  --exclude "storage/app/public/*" \
  --exclude "*/node_modules/*" \
  --exclude "*/.git/*" \
  --exclude "*/storage/logs/*" \
  --exclude "*/storage/framework/cache/*" \
  --exclude "*/storage/framework/sessions/*" \
  --exclude "*/storage/framework/views/*" \
  --exclude "*/.env"

echo "Done! Upload ~/Laravel/telegram-forward-system-deploy.zip to cPanel"
echo "Extract into your subdomain folder"
echo "Visit https://onebot.laordigital.com/install.php to finish setup"

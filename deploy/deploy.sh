#!/bin/bash
# ─────────────────────────────────────────────────────────────
#  MoviYum — Deploy / Update script
#  Run on the server after pushing a new version to GitHub:
#    bash /var/www/moviyum/deploy/deploy.sh
# ─────────────────────────────────────────────────────────────

set -e
APP_DIR="/var/www/moviyum"

echo "🚀 Starting deployment..."

cd "$APP_DIR"

# Put app in maintenance mode
sudo -u www-data php artisan down --refresh=15 --secret="moviyum-up"

# Pull latest code
echo "📥 Pulling latest code..."
git pull origin main

# Install/update PHP dependencies
echo "📦 Installing Composer dependencies..."
sudo -u www-data composer install --no-dev --optimize-autoloader --no-interaction

# Build frontend
echo "🏗  Building frontend assets..."
npm ci
npm run build

# Run new migrations
echo "🗃  Running migrations..."
sudo -u www-data php artisan migrate --force

# Clear and rebuild caches
echo "🧹 Rebuilding caches..."
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache
sudo -u www-data php artisan icons:cache 2>/dev/null || true

# Ensure storage link exists
sudo -u www-data php artisan storage:link 2>/dev/null || true

# Restart queue workers gracefully
echo "🔄 Restarting queue workers..."
sudo -u www-data php artisan queue:restart
supervisorctl restart moviyum-worker:*

# Bring app back online
sudo -u www-data php artisan up

echo "✅ Deployment complete!"

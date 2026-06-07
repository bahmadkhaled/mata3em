#!/bin/bash
# ─────────────────────────────────────────────────────────────
#  Mata3em — DigitalOcean Droplet Setup Script
#  Run as root on a fresh Ubuntu 22.04 LTS Droplet:
#    bash server-setup.sh YOUR_DOMAIN github_username github_repo
#
#  Example:
#    bash server-setup.sh mata3em.com acme Mata3em
# ─────────────────────────────────────────────────────────────

set -e

DOMAIN="${1:?Usage: $0 YOUR_DOMAIN GITHUB_USER GITHUB_REPO}"
GITHUB_USER="${2:?Usage: $0 YOUR_DOMAIN GITHUB_USER GITHUB_REPO}"
GITHUB_REPO="${3:?Usage: $0 YOUR_DOMAIN GITHUB_USER GITHUB_REPO}"
APP_DIR="/var/www/Mata3em"

echo "════════════════════════════════════════"
echo " Mata3em Server Setup"
echo " Domain : $DOMAIN"
echo " Repo   : $GITHUB_USER/$GITHUB_REPO"
echo "════════════════════════════════════════"

# ── 1. System update ─────────────────────────────────────────
echo "▶ Updating system packages..."
apt-get update -qq && apt-get upgrade -y -qq

# ── 2. Install Nginx ─────────────────────────────────────────
echo "▶ Installing Nginx..."
apt-get install -y -qq nginx

# ── 3. Install PHP 8.3 ───────────────────────────────────────
echo "▶ Installing PHP 8.3..."
apt-get install -y -qq software-properties-common
add-apt-repository -y ppa:ondrej/php
apt-get update -qq
apt-get install -y -qq \
    php8.3-fpm php8.3-cli php8.3-mysql php8.3-mbstring php8.3-xml \
    php8.3-gd php8.3-curl php8.3-zip php8.3-bcmath php8.3-intl \
    php8.3-imagick php8.3-tokenizer php8.3-fileinfo

# ── 4. Install Composer ──────────────────────────────────────
echo "▶ Installing Composer..."
curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# ── 5. Install Node.js 20 ────────────────────────────────────
echo "▶ Installing Node.js 20..."
curl -fsSL https://deb.nodesource.com/setup_20.x | bash -
apt-get install -y -qq nodejs

# ── 6. Install Supervisor (queue workers) ────────────────────
echo "▶ Installing Supervisor..."
apt-get install -y -qq supervisor

# ── 7. Install Certbot (Let's Encrypt wildcard SSL) ──────────
echo "▶ Installing Certbot with DigitalOcean DNS plugin..."
apt-get install -y -qq certbot python3-certbot-nginx python3-certbot-dns-digitalocean

# ── 8. Configure PHP-FPM ─────────────────────────────────────
echo "▶ Configuring PHP-FPM..."
sed -i 's/upload_max_filesize = 2M/upload_max_filesize = 20M/' /etc/php/8.3/fpm/php.ini
sed -i 's/post_max_size = 8M/post_max_size = 20M/' /etc/php/8.3/fpm/php.ini
sed -i 's/memory_limit = 128M/memory_limit = 256M/' /etc/php/8.3/fpm/php.ini
sed -i 's/max_execution_time = 30/max_execution_time = 120/' /etc/php/8.3/fpm/php.ini
systemctl restart php8.3-fpm

# ── 9. Clone the repository ──────────────────────────────────
echo "▶ Cloning repository..."
mkdir -p "$APP_DIR"
git clone "https://github.com/$GITHUB_USER/$GITHUB_REPO.git" "$APP_DIR"
chown -R www-data:www-data "$APP_DIR"
chmod -R 755 "$APP_DIR"
chmod -R 775 "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"

# ── 10. Install PHP dependencies ─────────────────────────────
echo "▶ Installing Composer dependencies..."
cd "$APP_DIR"
sudo -u www-data composer install --no-dev --optimize-autoloader --no-interaction

# ── 11. Install & build frontend ─────────────────────────────
echo "▶ Building frontend assets..."
cd "$APP_DIR"
npm ci
npm run build

# ── 12. Copy and configure .env ──────────────────────────────
echo "▶ Setting up .env..."
cp "$APP_DIR/deploy/.env.production" "$APP_DIR/.env"
echo ""
echo "⚠  IMPORTANT: Edit $APP_DIR/.env now with your actual values!"
echo "   Then run: php artisan key:generate"
echo "   Press ENTER when done..."
read -r

# ── 13. Run migrations + storage link ────────────────────────
echo "▶ Running migrations..."
cd "$APP_DIR"
sudo -u www-data php artisan key:generate
sudo -u www-data php artisan migrate --force
sudo -u www-data php artisan db:seed --class=AdminSeeder --force
sudo -u www-data php artisan db:seed --class=PlanSeeder --force
sudo -u www-data php artisan storage:link

# ── 14. Cache config/routes/views ────────────────────────────
echo "▶ Caching for production..."
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache

# ── 15. Configure Nginx ──────────────────────────────────────
echo "▶ Configuring Nginx..."
sed "s/YOUR_DOMAIN/$DOMAIN/g" "$APP_DIR/deploy/nginx.conf" > /etc/nginx/sites-available/Mata3em
ln -sf /etc/nginx/sites-available/Mata3em /etc/nginx/sites-enabled/Mata3em
rm -f /etc/nginx/sites-enabled/default
nginx -t && systemctl reload nginx

# ── 16. Configure Supervisor ─────────────────────────────────
echo "▶ Configuring queue workers..."
cp "$APP_DIR/deploy/supervisor.conf" /etc/supervisor/conf.d/Mata3em.conf
supervisorctl reread
supervisorctl update
supervisorctl start Mata3em-worker:*

# ── 17. Firewall ─────────────────────────────────────────────
echo "▶ Configuring firewall..."
ufw allow OpenSSH
ufw allow 'Nginx Full'
ufw --force enable

echo ""
echo "════════════════════════════════════════"
echo " ✅ Server setup complete!"
echo ""
echo " Next steps:"
echo " 1. Point your DNS to this server's IP"
echo " 2. Add DNS A record:  $DOMAIN → $(curl -s ifconfig.me)"
echo " 3. Add DNS A record:  *.$DOMAIN → $(curl -s ifconfig.me)"
echo " 4. Get wildcard SSL:"
echo "    certbot certonly --dns-digitalocean \\"
echo "      --dns-digitalocean-credentials ~/do-creds.ini \\"
echo "      -d $DOMAIN -d '*.$DOMAIN'"
echo " 5. Reload nginx: systemctl reload nginx"
echo "════════════════════════════════════════"

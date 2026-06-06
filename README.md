# MoviYum

Multi-tenant digital restaurant menus with QR codes, analytics, and Stripe billing.

## Stack

- Laravel 12, Livewire v4, Alpine.js, Tailwind CSS v4
- Stancl Tenancy, Laravel Cashier (Stripe)
- Spatie Media Library & Translatable

## Getting Started

```bash
git clone <repo-url> moviyum && cd moviyum
composer install
cp .env.example .env
php artisan key:generate
docker compose up -d
php artisan migrate
php artisan tenants:migrate
php artisan db:seed
php artisan db:seed --class=DemoSeeder
npm install && npm run dev
php artisan serve
php artisan queue:work
php artisan schedule:work
```

Add to your hosts file for the demo tenant:

```
127.0.0.1 demo.localhost
```

Tenant URLs: `{slug}.{TENANT_DOMAIN_SUFFIX}` (e.g. `demo.localhost:8000`).

Central app: `http://localhost:8000`  
Super admin: `http://localhost:8000/admin` (default: `admin@moviyum.com` / `password`)  
Demo sandbox: `http://localhost:8000/demo` → `demo@moviyum.com` / `demo1234`

## Stripe

Add to `.env`:

```
STRIPE_KEY=pk_test_
STRIPE_SECRET=sk_test_
STRIPE_WEBHOOK_SECRET=whsec_
CASHIER_CURRENCY=usd
CASHIER_CURRENCY_LOCALE=en
```

Create Stripe products/prices:

```bash
php artisan db:seed --class=StripePlanSeeder
```

Webhook endpoint (central domain): `POST /stripe/webhook`

### Testing Stripe Webhooks Locally

1. Install [Stripe CLI](https://stripe.com/docs/stripe-cli)
2. Login: `stripe login`
3. Forward webhooks to your local server:

```bash
stripe listen --forward-to localhost:8000/stripe/webhook
```

4. Copy the webhook signing secret shown and add to `.env`:

```
STRIPE_WEBHOOK_SECRET=whsec_...
```

5. Trigger test events:

```bash
stripe trigger payment_intent.succeeded
stripe trigger customer.subscription.deleted
stripe trigger invoice.payment_failed
```

### Stripe Test Cards

- Success: `4242 4242 4242 4242`
- Decline: `4000 0000 0000 0002`
- Requires authentication: `4000 0025 0000 3155`
- Expiry: any future date, CVC: any 3 digits

## Production DNS

Add a wildcard DNS A record:

```
*.moviyum.com → your server IP
```

Set in `.env`:

```
CENTRAL_DOMAIN=moviyum.com
TENANT_DOMAIN_SUFFIX=moviyum.com
APP_URL=https://moviyum.com
```

### Nginx (wildcard subdomain)

```nginx
server {
    listen 80;
    server_name *.moviyum.com moviyum.com;
    root /var/www/moviyum/public;
    index index.php;
    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## Testing

```bash
php artisan test --parallel
php artisan test tests/Feature/Api/
php artisan test tests/Feature/Api/AuthTest.php
```

API tests use Pest with an isolated SQLite database (`database/testing.sqlite`). Tenant databases are created per test and cleaned up automatically.

### Observability (optional)

```bash
composer require sentry/sentry-laravel
php artisan sentry:publish --dsn

composer require laravel/telescope --dev
php artisan telescope:install
php artisan migrate
```

Register `App\Providers\TelescopeServiceProvider` in `bootstrap/providers.php` after install. Set `TELESCOPE_ENABLED=false` in production unless debugging.

GitHub Actions secrets for deploy: `SERVER_HOST`, `SERVER_USER`, `SERVER_SSH_KEY`, `SENTRY_LARAVEL_DSN`.

## Deploy

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
npm ci && npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan storage:link
```

Run a queue worker (tenant DB provisioning in production):

```bash
php artisan queue:work --queue=tenants,default
```

Docker Compose includes Redis and a queue worker service.

## Docker

```bash
docker compose up -d
```

Set `QUEUE_CONNECTION=redis`, `REDIS_HOST=redis`, `CACHE_STORE=redis`, `SESSION_DRIVER=redis` in `.env`.

## Scheduled tasks

```bash
php artisan schedule:work
```

Or add to cron: `* * * * * php /var/www/moviyum/artisan schedule:run`

- `moviyum:trial-ending-emails` — daily at 09:00
- `moviyum:suspend-expired-trials` — daily at midnight
- `moviyum:reset-demo` — daily at 04:00 (demo sandbox reset)

## Custom domains & SSL (Caddy)

For on-demand TLS, Caddy can ask the app which domains are allowed:

```
{
  on_demand_tls {
    ask http://localhost:8000/api/domain-check
  }
}
*.moviyum.com, moviyum.com {
  tls { on_demand }
  reverse_proxy localhost:8000
}
```

Tenants on Pro/Enterprise add a CNAME to `tenants.moviyum.com` and verify via Settings → Custom Domain.

## Production Deployment

### Server requirements

- Ubuntu 22.04 LTS
- Docker + Docker Compose v2
- 2 vCPUs, 4GB RAM minimum (DigitalOcean Droplet $24/mo)
- Domain: `moviyum.com` pointing to server IP
- Wildcard DNS: `*.moviyum.com` pointing to same IP

### First deploy

```bash
# 1. SSH into server
ssh ubuntu@{SERVER_IP}

# 2. Clone repo
git clone https://github.com/yourusername/moviyum.git /var/www/moviyum
cd /var/www/moviyum

# 3. Environment setup
cp .env.example .env
nano .env  # Fill in all values

# 4. Start services
docker compose -f docker-compose.prod.yml up -d --build

# 5. Get SSL certificate (wildcard — requires DNS challenge)
docker run --rm \
  -v ./docker/certbot/conf:/etc/letsencrypt \
  certbot/certbot certonly \
  --manual \
  --preferred-challenges=dns \
  -d moviyum.com \
  -d *.moviyum.com

# 6. Restart nginx after cert
docker restart moviyum-nginx

# 7. Run migrations and seed
docker exec moviyum-app php artisan migrate --force
docker exec moviyum-app php artisan db:seed --force

# 8. Seed demo tenant
docker exec moviyum-app php artisan db:seed --class=DemoSeeder
```

### GitHub secrets

- `SERVER_HOST`, `SERVER_USER`, `SERVER_SSH_KEY`
- `SENTRY_LARAVEL_DSN`

### S3 / Cloudflare R2 setup

1. Create Cloudflare R2 bucket named `moviyum-media`
2. Generate API token with R2 write permissions
3. Set in `.env`:

```
AWS_ACCESS_KEY_ID={R2_access_key}
AWS_SECRET_ACCESS_KEY={R2_secret}
AWS_DEFAULT_REGION=auto
AWS_BUCKET=moviyum-media
AWS_ENDPOINT=https://{account_id}.r2.cloudflarestorage.com
AWS_URL=https://media.moviyum.com
MEDIA_DISK=s3
```

Production uses `docker-compose.prod.yml` (queue + scheduler as separate containers). Local development continues to use `docker-compose.yml` (MySQL only).

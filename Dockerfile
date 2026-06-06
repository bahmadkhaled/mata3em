FROM php:8.2-fpm-alpine

RUN apk add --no-cache \
    nginx supervisor curl git zip unzip \
    libpng-dev libjpeg-dev libwebp-dev \
    freetype-dev oniguruma-dev libxml2-dev \
    nodejs npm mysql-client

RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd xml

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-scripts

COPY package.json package-lock.json ./
RUN npm ci --production=false

COPY . .

RUN npm run build \
    && composer dump-autoload --optimize \
    && php artisan storage:link \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage

EXPOSE 9000
CMD ["php-fpm"]

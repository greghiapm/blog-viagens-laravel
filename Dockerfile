FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM php:8.3-apache
RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip libzip-dev libicu-dev libpng-dev libjpeg62-turbo-dev libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" gd intl zip pdo_mysql opcache exif \
    && a2enmod rewrite headers expires \
    && : > /etc/apache2/ports.conf \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/blog.ini

WORKDIR /var/www/html
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-scripts --no-autoloader --prefer-dist
COPY . .
COPY --from=assets /app/public/build public/build
RUN composer dump-autoload --optimize --no-dev

# Demonstração: o banco de exemplo (SQLite) já vai pronto na imagem e volta ao início a cada reinício.
RUN touch database/database.sqlite \
    && export APP_KEY=base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA= APP_LOCALE=pt_BR APP_TIMEZONE=America/Sao_Paulo DB_CONNECTION=sqlite CACHE_STORE=array SESSION_DRIVER=array BLOG_DEMO=true \
    && php artisan migrate --seed --force \
    && php artisan storage:link \
    && chown -R www-data:www-data storage bootstrap/cache database

CMD ["sh", "docker/start.sh"]

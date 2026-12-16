# ==========================
# Stage 1 — Composer
# ==========================
FROM php:8.4-cli-alpine AS vendor

RUN apk add --no-cache \
    git \
    unzip \
    zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --prefer-dist \
    --optimize-autoloader \
    --no-interaction \
    --no-scripts

COPY . .



# ==========================
# Stage 2 — Frontend
# ==========================
FROM node:24-alpine AS frontend

WORKDIR /app

COPY package*.json ./

RUN npm ci

COPY . .

RUN npm run build


# ==========================
# Stage 3 — Production
# ==========================
FROM php:8.4-fpm-alpine

RUN apk add --no-cache \
    bash \
    curl \
    libpng-dev \
    libjpeg-turbo-dev \
    libzip-dev \
    oniguruma-dev \
    unzip \
    && docker-php-ext-install \
        pdo \
        pdo_mysql \
        zip \
        mbstring

WORKDIR /var/www/ace

COPY --from=vendor /app ./

COPY --from=frontend /app/public/build ./public/build

RUN chown -R www-data:www-data /var/www/ace \
    && chmod -R 775 storage bootstrap/cache

USER www-data

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
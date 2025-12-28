# Stage 1: build frontend
FROM node:18-alpine AS nodebuild
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build

# Stage 2: Laravel runtime
FROM php:8.3-cli

WORKDIR /var/www

RUN apt-get update && apt-get install -y \
    git unzip \
    libpng-dev libonig-dev libxml2-dev \
    libzip-dev libicu-dev zip curl

RUN docker-php-ext-install \
    pdo_mysql mbstring exif pcntl bcmath gd intl zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
COPY . .
COPY --from=nodebuild /app/public/build /var/www/public/build

RUN composer install --no-interaction --optimize-autoloader

EXPOSE 8000
CMD php artisan serve --host=0.0.0.0 --port=8000

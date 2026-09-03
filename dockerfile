# =========================================================
# Etapa 1: dependencias de PHP con Composer
# =========================================================
FROM composer:2.7 AS composer_deps

WORKDIR /app

# Copiamos solo lo necesario para instalar deps primero.
# Así, si después cambiás código pero no composer.json,
# Docker reusa esta capa del caché y no reinstala todo.
COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --no-scripts \
        --no-autoloader \
        --prefer-dist

COPY . .
RUN composer dump-autoload --optimize --no-dev


# =========================================================
# Etapa 2: build de assets con Node/Vite
# =========================================================
FROM node:20-alpine AS node_build

WORKDIR /app

COPY package.json package-lock.json* ./
RUN npm install

COPY . .
RUN npm run build


# =========================================================
# Etapa 3: imagen final, solo PHP-FPM + lo ya compilado
# =========================================================
FROM php:8.2-fpm-alpine AS app

# Extensiones que Laravel + tus paquetes (dompdf, qr-code, intl) necesitan.
# $PHPIZE_DEPS trae gcc/make/autoconf, necesarios para compilar extensiones en Alpine.
RUN apk add --no-cache $PHPIZE_DEPS \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        libzip-dev \
        icu-dev \
        oniguruma-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        pdo_mysql \
        mbstring \
        zip \
        exif \
        pcntl \
        gd \
        intl \
        bcmath \
    && apk del $PHPIZE_DEPS

WORKDIR /var/www/html

# Traemos SOLO el resultado de las etapas anteriores,
# no las herramientas de build (composer, node, npm).
COPY --from=composer_deps /app/vendor ./vendor
COPY --from=node_build /app/public/build ./public/build
COPY . .

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]
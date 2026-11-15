FROM php:8.3-fpm-alpine

# Dependensi runtime
RUN apk add --no-cache \
    git unzip libzip libpng nodejs npm \
    && apk add --no-cache --virtual .build-deps \
        libzip-dev libpng-dev build-base \
    && docker-php-ext-install pdo_mysql zip gd \
    && apk del .build-deps

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Langsung jalankan php-fpm, tanpa entrypoint script
CMD ["php-fpm"]
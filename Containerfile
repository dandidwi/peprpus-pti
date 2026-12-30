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

# Copy entrypoint script & pastikan format line-ending LF (aman untuk Windows/Linux/Mac)
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i '1s/^\xEF\xBB\xBF//' /usr/local/bin/entrypoint.sh \
    && sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www/html

ENTRYPOINT ["sh", "/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]

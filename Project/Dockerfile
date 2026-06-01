FROM php:8.4-fpm AS builder

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev zip curl \
    && docker-php-ext-install pdo pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --ignore-platform-reqs --prefer-dist

COPY . .

FROM php:8.4-fpm AS runtime

# install only runtime deps if needed (keep minimal)
RUN apt-get update && apt-get install -y --no-install-recommends \
    libzip4 \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www
COPY --from=builder /app /var/www

USER www-data
CMD ["php-fpm"]
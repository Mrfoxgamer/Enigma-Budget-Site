FROM php:8.4-fpm AS builder

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev zip curl \
    && docker-php-ext-install pdo pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

FROM composer:2 AS vendor
WORKDIR /app

# copy full project so path repos / scripts that need files won't fail
COPY . .

# safer install for CI/container builds
RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --prefer-dist \
    --no-interaction \
    --no-progress \
    --ignore-platform-reqs \
    --no-scripts \
    --no-plugins

FROM php:8.4-fpm AS runtime

# install only runtime deps if needed (keep minimal)
RUN apt-get update && apt-get install -y --no-install-recommends \
    libzip-dev unzip \
    && docker-php-ext-install pdo pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www
COPY . .
COPY --from=vendor /app/vendor /var/www/vendor

USER www-data
CMD ["php-fpm"]
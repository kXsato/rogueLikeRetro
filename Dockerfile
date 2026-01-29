FROM php:8.2-cli-alpine

RUN apk add --no-cache \
    bash \
    git \
    zip \
    unzip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY composer.json composer.lock* ./
RUN composer install --no-dev --optimize-autoloader

COPY . .

ENTRYPOINT ["php", "bin/game.php"]
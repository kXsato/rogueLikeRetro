FROM php:8.2-cli-alpine

RUN apk add --no-cache \
    bash \
    git \
    zip \
    unzip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

CMD ["sh", "-c", "[ ! -f vendor/autoload.php ] && composer install; exec php bin/game.php"]
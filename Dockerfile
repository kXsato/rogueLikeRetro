FROM php:8.2-cli-alpine

RUN apk add --no-cache \
    bash \
    git \
    zip \
    unzip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

# On ne copie rien ici pour laisser le volume docker-compose gérer le code en direct
CMD ["php", "bin/game.php"]
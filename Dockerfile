FROM node:22-alpine AS assets
WORKDIR /app
COPY . .
RUN npm install && npm run build

FROM dunglas/frankenphp:1-php8.4-bookworm
RUN install-php-extensions intl zip pdo_mysql
WORKDIR /app
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY . .
COPY --from=assets /app/public/build public/build
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache && composer install --no-dev --optimize-autoloader --no-interaction
COPY Caddyfile /etc/frankenphp/Caddyfile
ENV PORT=80

FROM php:8.4-cli-alpine

WORKDIR /var/www/html

RUN apk add --no-cache bash git unzip sqlite-dev mysql-client \
    && docker-php-ext-install pdo_mysql pdo_sqlite

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./

RUN composer install --no-dev --prefer-dist --no-interaction --no-scripts

COPY . .

EXPOSE 8000

CMD ["sh", "-c", "if [ -z \"$APP_KEY\" ]; then APP_KEY=\"base64:$(php -r 'echo base64_encode(random_bytes(32));')\" && export APP_KEY; fi; php artisan migrate --force && php artisan db:seed --force && php artisan serve --host=0.0.0.0 --port=8000"]

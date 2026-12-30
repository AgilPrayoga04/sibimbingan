FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

ENV APP_ENV=production
ENV APP_DEBUG=false
ENV DB_CONNECTION=sqlite
ENV SESSION_DRIVER=file
ENV SESSION_SECURE_COOKIE=true
ENV SESSION_SAME_SITE=none
ENV CACHE_STORE=file

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && cp -f .env.example .env \
    && sed -i 's/^APP_ENV=.*/APP_ENV=production/' .env \
    && sed -i 's/^APP_DEBUG=.*/APP_DEBUG=false/' .env \
    && sed -i 's/^SESSION_DRIVER=.*/SESSION_DRIVER=file/' .env \
    && sed -i 's/^CACHE_STORE=.*/CACHE_STORE=file/' .env \
    && printf '\nSESSION_SECURE_COOKIE=true\nSESSION_SAME_SITE=none\n' >> .env \
    && touch database/database.sqlite \
    && php artisan key:generate --force \
    && php artisan migrate:fresh --seed --force \
    && php artisan config:clear \
    && chmod -R 777 storage bootstrap/cache database

EXPOSE 7860

CMD ["sh", "-c", "php artisan serve --host=0.0.0.0 --port=${PORT:-7860}"]

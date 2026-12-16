# Image de production Musae pour Render (Laravel 12 + Inertia/Vue)
FROM dunglas/frankenphp:1-php8.4-bookworm

# setcap -r : Render interdit l'élévation de privilèges, on retire donc la
# capability cap_net_bind_service du binaire FrankenPHP (inutile sur le port 10000)
RUN install-php-extensions pdo_pgsql pdo_sqlite intl zip bcmath opcache \
    && apt-get update \
    && apt-get install -y --no-install-recommends curl ca-certificates git unzip libcap2-bin \
    && curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y --no-install-recommends nodejs \
    && rm -rf /var/lib/apt/lists/* \
    && setcap -r /usr/local/bin/frankenphp

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Dépendances PHP (cache Docker)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# Dépendances JS (cache Docker)
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund

# Code de l'application
COPY . .
RUN composer dump-autoload --optimize --no-dev \
    && php artisan package:discover --ansi \
    && npm run build \
    && rm -rf node_modules \
    && chmod -R ug+rwX storage bootstrap/cache

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    PORT=10000

EXPOSE 10000

CMD ["sh", "/app/docker/start.sh"]

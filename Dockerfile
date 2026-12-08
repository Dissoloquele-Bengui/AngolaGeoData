# AngolaGeoData — imagem de produção
#   Apache + PHP 8.3 (Laravel), worker da fila e scheduler (supervisord)
#   e Python 3 para o scraper (scraper/app.py).

# ---- 1. Dependências PHP ---------------------------------------------------
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist \
        --no-interaction --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-scripts

# ---- 2. Frontend (Vite) ----------------------------------------------------
FROM node:20-alpine AS frontend
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY . .
RUN npm run build

# ---- 3. Imagem final -------------------------------------------------------
FROM php:8.3-apache

# python3-requests e python3-bs4 vêm do Debian: são as dependências do
# scraper (scraper/requirements.txt), sem precisar de pip na imagem.
RUN apt-get update && apt-get install -y --no-install-recommends \
        libzip-dev libpng-dev libjpeg-dev libfreetype6-dev libicu-dev \
        supervisor python3 python3-requests python3-bs4 \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql exif pcntl bcmath gd zip intl \
    && docker-php-ext-enable opcache \
    && a2enmod rewrite headers \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

RUN { \
        echo 'memory_limit = 256M'; \
        echo 'upload_max_filesize = 20M'; \
        echo 'post_max_size = 24M'; \
        echo 'expose_php = Off'; \
        echo 'opcache.enable = 1'; \
        echo 'opcache.validate_timestamps = 0'; \
    } > /usr/local/etc/php/conf.d/app.ini

# Apache serve o public/ do Laravel, com .htaccess activo.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && printf '<Directory ${APACHE_DOCUMENT_ROOT}>\n    Options -Indexes +FollowSymLinks\n    AllowOverride All\n    Require all granted\n</Directory>\nServerName localhost\nServerTokens Prod\nServerSignature Off\nHeader unset X-Powered-By\n' \
        > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel

WORKDIR /var/www/html
COPY --from=vendor /app /var/www/html
COPY --from=frontend /app/public/build /var/www/html/public/build

# www-data é dono do projecto: o scraper (corre no worker, como www-data)
# escreve em database/data/. /var/www/.config é a pasta do tinker (psysh).
RUN mkdir -p /var/www/.config \
    && chown -R www-data:www-data /var/www/html /var/www/.config \
    && chmod -R ug+rwX storage bootstrap/cache database/data

COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint

ENV SCRAPER_PYTHON=/usr/bin/python3

EXPOSE 80
HEALTHCHECK --interval=30s --timeout=5s --start-period=60s --retries=3 \
    CMD php -r 'exit(@file_get_contents("http://127.0.0.1/up") === false ? 1 : 0);'

ENTRYPOINT ["entrypoint"]

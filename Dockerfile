# ---------- 1) Build Frontend (Vite) ----------
FROM node:20-alpine AS nodebuilder
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY resources ./resources
COPY vite.config.* ./
COPY public ./public
RUN npm run build


# ---------- 2) Install PHP deps (Composer) ----------
FROM composer:2 AS composerbuilder
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --optimize-autoloader
COPY . .


# ---------- 3) Runtime (PHP + Nginx) ----------
FROM php:8.2-fpm-alpine

# System deps
RUN apk add --no-cache nginx supervisor bash curl \
    icu-dev oniguruma-dev libzip-dev zip unzip \
    && docker-php-ext-install intl pdo pdo_mysql pdo_pgsql zip

WORKDIR /var/www/html

# Copy app
COPY --from=composerbuilder /app /var/www/html

# Copy Vite build output
COPY --from=nodebuilder /app/public/build /var/www/html/public/build

# Nginx config
COPY docker/nginx.conf /etc/nginx/http.d/default.conf

# Supervisor config
COPY docker/supervisord.conf /etc/supervisord.conf

# Start script
COPY docker/start.sh /start.sh
RUN chmod +x /start.sh

# Permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80
CMD ["/start.sh"]

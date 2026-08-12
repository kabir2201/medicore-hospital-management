# ---- Stage 1: Build frontend assets (Tailwind v4 + Vite) ----
FROM node:20-alpine AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

# ---- Stage 2: PHP + Nginx runtime ----
FROM richarvey/nginx-php-fpm:3.1.6

# App source (vendor/ and node_modules/ are excluded via .dockerignore)
COPY . /var/www/html

# Built Vite assets from stage 1 (overwrite the empty public/build)
COPY --from=frontend /app/public/build /var/www/html/public/build

WORKDIR /var/www/html

# Install PHP dependencies fresh, for Linux, at build time (not on every container start)
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# We already ran composer above, so tell the base image to skip its own auto-composer step
ENV SKIP_COMPOSER=1
ENV WEBROOT=/var/www/html/public
ENV PHP_ERRORS_STDERR=1
ENV RUN_SCRIPTS=1
ENV REAL_IP_HEADER=1

# Laravel production config
ENV APP_ENV=production
ENV APP_DEBUG=false
ENV LOG_CHANNEL=stderr

CMD ["/start.sh"]

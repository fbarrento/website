# syntax=docker/dockerfile:1
# Production image for barrento.dev: serversideup/php FrankenPHP (HTTP on 8080,
# runs as www-data, health check on HEALTHCHECK_PATH). Built by Komodo on the
# ptbdynamic platform and pushed to ghcr.io/fbarrento/website.

ARG PHP_IMAGE=serversideup/php:8.4-frankenphp-v5.2.2
ARG NODE_IMAGE=node:22.23.5-bookworm-slim

FROM ${PHP_IMAGE} AS base
USER root
# opentelemetry: hooks for the Laravel auto-instrumentation (composer package
# open-telemetry/opentelemetry-auto-laravel); protobuf: fast OTLP encoding,
# same version as google/protobuf in composer.lock. Tracing stays off unless
# OTEL_PHP_AUTOLOAD_ENABLED is set, which only deploy/stack.yml does.
RUN install-php-extensions gd opentelemetry-1.5.0 protobuf-5.36.2
USER www-data

# PHP dependencies, without dev packages.
FROM base AS vendor
COPY --chown=www-data:www-data composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --no-autoloader --no-scripts

# Vite assets. Tailwind scans Blade views in vendor/, so it needs the vendor tree.
FROM ${NODE_IMAGE} AS assets
WORKDIR /app
ENV PUPPETEER_SKIP_DOWNLOAD=true
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY . .
COPY --from=vendor /var/www/html/vendor ./vendor
RUN npm run build

FROM base
ENV PHP_OPCACHE_ENABLE=1 \
    HEALTHCHECK_PATH=/up \
    AUTORUN_ENABLED=true \
    AUTORUN_LARAVEL_MIGRATION=false \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    SESSION_DRIVER=cookie \
    CACHE_STORE=file \
    QUEUE_CONNECTION=sync
COPY --chown=www-data:www-data --from=vendor /var/www/html/vendor ./vendor
COPY --chown=www-data:www-data . .
COPY --chown=www-data:www-data --from=assets /app/public/build ./public/build
# The Prezet index (SQLite) is built from the markdown in the image, so the
# container needs no volume: every replica carries the same content.
RUN composer dump-autoload --no-dev --optimize --classmap-authoritative \
 && touch database/prezet.sqlite \
 && php artisan prezet:index --fresh

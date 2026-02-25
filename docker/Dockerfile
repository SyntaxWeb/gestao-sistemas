ARG BASE_IMAGE=ghcr.io/syntaxweb/php-base:8.3-alpine
FROM ${BASE_IMAGE}

USER root

# Extensoes essenciais para Laravel/composer
RUN apk add --no-cache oniguruma-dev libxml2-dev \
    && docker-php-ext-install mbstring xml

WORKDIR /var/www/html

COPY --chown=appuser:appuser . /var/www/html

RUN composer install --no-interaction --prefer-dist --optimize-autoloader \
    && cp .env.example .env \
    && chown -R appuser:appuser /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

COPY --chown=appuser:appuser ./docker/entrypoint.sh /usr/local/bin/app-entrypoint.sh
RUN chmod +x /usr/local/bin/app-entrypoint.sh

USER appuser

ENTRYPOINT ["/usr/local/bin/app-entrypoint.sh"]

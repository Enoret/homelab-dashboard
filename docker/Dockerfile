# Homelab Dashboard - Docker Image
# https://hub.docker.com/r/mbraut/homelab-dashboard

FROM php:8.2-apache

LABEL maintainer="mbraut"
LABEL description="Dashboard personal para gestionar aplicaciones de Homelab"
LABEL version="1.0"

RUN docker-php-ext-install fileinfo
RUN a2enmod rewrite

WORKDIR /var/www/html

COPY index.html .
COPY admin-portal.html .
COPY api/ ./api/

RUN mkdir -p data uploads && \
    echo '[]' > data/sections.json && \
    echo '[]' > data/apps.json && \
    echo '[]' > data/links.json && \
    echo '{}' > data/portal-theme.json

RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html && \
    chmod -R 775 data uploads

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=3s --start-period=5s --retries=3 \
    CMD curl -f http://localhost/ || exit 1

CMD ["apache2-foreground"]

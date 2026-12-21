# Image PHP de Stag'SIO : Apache, PHP 8.3, driver PDO PostgreSQL et Composer.
FROM php:8.3-apache

# Driver PostgreSQL pour PDO ; git et unzip servent à Composer.
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev git unzip \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# Composer, recopié depuis son image officielle.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Réglages de développement : toutes les erreurs et tous les avertissements
# s'affichent, y compris les « Deprecated ».
RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

# Apache ne sert que le dossier public/ : src/, config/ et vendor/ restent
# hors d'atteinte du navigateur.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html

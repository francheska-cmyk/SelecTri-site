# Image du serveur web de SelecTri : Apache + PHP 8.2
FROM php:8.2-apache

# 1. Outils nécessaires à Composer (unzip) et extension PDO pour MySQL
RUN apt-get update && apt-get install -y unzip \
    && docker-php-ext-install pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# 2. Réécriture d'URL : nécessaire pour le fichier public/.htaccess
RUN a2enmod rewrite

# 3. La racine du site est le dossier public (le reste du code n'est pas accessible depuis le navigateur)
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && printf '<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/selectri.conf \
    && a2enconf selectri

# 4. Composer, copié depuis son image officielle
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 5. Copie du code puis installation des dépendances (dossier vendor)
WORKDIR /var/www/html
COPY . .
RUN composer install --no-interaction --no-dev

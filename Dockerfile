# ==============================
# Image PHP officielle avec Apache
# ==============================
FROM php:8.2-apache

# ==============================
# Dépendances système + PostgreSQL
# ==============================
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    && docker-php-ext-install \
        pdo_pgsql \
        pgsql \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# ==============================
# Activer mod_rewrite pour Laravel
# ==============================
RUN a2enmod rewrite

# ==============================
# Installer Composer
# ==============================
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# ==============================
# Dossier de travail
# ==============================
WORKDIR /var/www/html

# ==============================
# Copier le projet Laravel
# ==============================
COPY . .

# ==============================
# Permissions Laravel
# ==============================
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# ==============================
# Installer les dépendances PHP
# ==============================
RUN composer install --no-dev --optimize-autoloader

# ==============================
# Apache : DocumentRoot → /public
# ==============================
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/000-default.conf \
    /etc/apache2/apache2.conf

# ==============================
# Exposer le port
# ==============================
EXPOSE 80

# ==============================
# Démarrage Apache
# ==============================
CMD ["apache2-foreground"]

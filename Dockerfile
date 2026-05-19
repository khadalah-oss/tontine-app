# Utilise l'image PHP officielle avec Apache
FROM php:8.2-apache

# Installation des extensions PHP nécessaires pour Laravel et MySQL
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    libzip-dev

# Nettoyage du cache pour alléger l'image
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Installation des extensions PHP
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Activation du module rewrite d'Apache (obligatoire pour Laravel)
RUN a2enmod rewrite

# Définition du répertoire de travail dans le conteneur
WORKDIR /var/www/html

# Copie de tout le projet dans le conteneur
COPY . /var/www/html

# Installation de Composer de manière sécurisée
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Modification des permissions pour qu'Apache puisse écrire dans les dossiers de Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

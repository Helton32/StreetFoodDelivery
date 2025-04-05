#!/bin/bash

# Afficher les commandes exécutées et leurs erreurs
set -x

# Installer Composer si nécessaire
if ! command -v composer &> /dev/null
then
    echo "Composer not found. Installing..."
    php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
    php composer-setup.php
    php -r "unlink('composer-setup.php');"
    mv composer.phar /usr/local/bin/composer
    chmod +x /usr/local/bin/composer
fi

# Aller à la racine du projet
cd ..

# Installer les dépendances Composer
composer install --no-interaction --no-dev --prefer-dist

# Installer les dépendances NPM
npm install
npm run build

# Supprimer le contenu actuel de public_html
rm -rf public_html/*

# Copier le contenu du dossier public dans public_html
cp -R public/* public_html/

# Copier index.php à la racine de public_html
cp index.php public_html/index.php

# Aller dans public_html
cd public_html

# Générer la clé d'application
php artisan key:generate

# Nettoyer les caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

echo "Déploiement terminé avec succès !"

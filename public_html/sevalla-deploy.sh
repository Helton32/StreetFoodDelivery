#!/bin/bash

# Afficher les commandes exécutées et leurs erreurs
set -x

# Aller à la racine du projet
cd ..

# Créer explicitement le dossier public_html s'il n'existe pas
mkdir -p public_html

# Nettoyer le dossier public_html
rm -rf public_html/*

# Copier tous les fichiers du projet dans public_html
cp -R . public_html/

# Supprimer certains fichiers/dossiers inutiles de public_html
rm -rf public_html/.git
rm -rf public_html/node_modules
rm -rf public_html/vendor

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

# Installer les dépendances Composer dans public_html
cd public_html
composer install --no-interaction --no-dev --prefer-dist

# Installer les dépendances NPM et construire
npm install
npm run build

# Générer la clé d'application
php artisan key:generate

# Nettoyer les caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

echo "Déploiement terminé avec succès !"

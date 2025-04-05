#!/bin/bash

# Se déplacer dans le dossier parent
cd ..

# Vérifier que Composer est installé
if ! command -v composer &> /dev/null
then
    echo "Composer could not be found"
    exit 1
fi

# Installer les dépendances Composer
composer install --no-interaction --no-dev --prefer-dist

# Vérifier que npm est installé
if ! command -v npm &> /dev/null
then
    echo "npm could not be found"
    exit 1
fi

# Copier le contenu du dossier public dans public_html
cp -R public/* public_html/

# Copier index.php à la racine
cp index.php public_html/index.php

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

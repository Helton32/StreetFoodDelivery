#!/bin/bash

# Créer le dossier public_html s'il n'existe pas
mkdir -p public_html

# Nettoyer le dossier public_html
rm -rf public_html/*

# Copier le contenu du dossier public dans public_html
cp -R public/* public_html/

# Copier le fichier index.php à la racine dans public_html
cp index.php public_html/index.php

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

# Installer les dépendances NPM
npm ci
npm run build

# Générer la clé d'application
php artisan key:generate

# Nettoyer les caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Exécuter les migrations (optionnel, à décommenter si nécessaire)
# php artisan migrate --force

echo "Déploiement terminé avec succès !"

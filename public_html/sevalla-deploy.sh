#!/bin/bash

# Afficher les commandes exécutées et leurs erreurs
set -x

# Aller à la racine du projet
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

# Supprimer le contenu actuel de public_html
rm -rf public_html/*

# Copier le contenu du dossier public dans public_html
cp -R public/* public_html/

# Copier index.php à la racine de public_html
cp index.php public_html/index.php

# Aller dans public_html
cd public_html

# Installer les dépendances NPM et construire
npm install
npm run build

# Retourner à la racine du projet
cd ..

# Générer la clé d'application
php artisan key:generate

# Nettoyer les caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

echo "Déploiement terminé avec succès !"

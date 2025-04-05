#!/bin/bash

# Se déplacer dans le dossier courant (qui sera public_html sur Sevalla)
cd "$(dirname "$0")"

# Copier le contenu du dossier public
cp -R ../public/* .

# Copier index.php à la racine
cp ../index.php ./index.php

# Vérifier que Composer est installé
if ! command -v composer &> /dev/null
then
    echo "Composer could not be found"
    exit 1
fi

# Installer les dépendances Composer (depuis le dossier parent)
cd ..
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

# Revenir dans public_html
cd public_html

echo "Déploiement terminé avec succès !"

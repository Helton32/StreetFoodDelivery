#!/bin/bash

# Aller dans le répertoire du projet
cd $DEPLOY_DIR

# Activer le mode maintenance
php artisan down

# Récupérer les dernières modifications
git pull origin SevL

# Installer les dépendances Composer
composer install --no-interaction --no-dev --prefer-dist

# Installer les dépendances NPM
npm ci
npm run build

# Mettre à jour les clés et caches
php artisan key:generate
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Exécuter les migrations (optionnel, à adapter selon vos besoins)
php artisan migrate --force

# Désactiver le mode maintenance
php artisan up

echo "Déploiement terminé avec succès !"

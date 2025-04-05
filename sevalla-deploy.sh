#!/bin/bash

# Mode strict et verbeux
set -ex

# Créer explicitement le dossier public_html
mkdir -p public_html

# Se déplacer dans public_html
cd public_html

# Copier tous les fichiers du projet dans public_html
cp -R ../public/* .
cp ../index.php .
cp -R ../vendor .
cp -R ../bootstrap .
cp -R ../config .
cp -R ../routes .
cp -R ../app .
cp -R ../resources .
cp -R ../storage .
cp ../.env .

# Vérifier et installer PHP si nécessaire
if ! command -v php &> /dev/null; then
    echo "PHP non trouvé. Installation manuelle requise."
    cat << EOL > index.php
<?php
echo "Erreur : PHP n'est pas installé. Veuillez contacter le support technique pour installer PHP.";
EOL
    exit 1
fi

# Vérifier et installer Composer si nécessaire
if ! command -v composer &> /dev/null; then
    echo "Composer non trouvé. Installation manuelle requise."
    cat << EOL > index.php
<?php
echo "Erreur : Composer n'est pas installé. Veuillez contacter le support technique pour installer Composer.";
EOL
    exit 1
fi

# Créer les répertoires essentiels
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p bootstrap/cache

# Installer les dépendances Composer
composer install --no-interaction --no-dev --prefer-dist

# Installer les dépendances npm
npm install
npm run build

# Générer la clé d'application
php artisan key:generate

# Nettoyer les caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Créer .htaccess
cat > .htaccess << EOL
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
EOL

# Vérifier le contenu final
echo "Contenu final de public_html :"
ls -la

echo "Déploiement terminé avec succès !"

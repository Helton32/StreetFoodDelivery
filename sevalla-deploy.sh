#!/bin/bash

# Mode strict et verbeux
set -ex

# S'assurer que nous sommes dans le bon répertoire
cd "$(dirname "$0")"

# Créer les répertoires essentiels
mkdir -p vendor
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p bootstrap/cache

# Copier les fichiers essentiels
cp -R public/* .
cp index.php .

# Installer les dépendances
npm install
npm run build

# Commandes Laravel
php artisan key:generate
php artisan config:clear
php artisan cache:clear

# Créer .htaccess
cat > .htaccess << EOL
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
EOL

echo "Déploiement terminé avec succès !"

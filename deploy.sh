#!/bin/bash

# Mode strict et verbeux
set -ex

# Créer explicitement le dossier public_html
mkdir -p public_html

# Nettoyer le dossier public_html
rm -rf public_html/*

# Copier les fichiers essentiels
cp -R public/* public_html/
cp index.php public_html/
cp -R vendor public_html/
cp -R bootstrap public_html/
cp -R config public_html/
cp -R routes public_html/
cp -R app public_html/
cp -R resources public_html/
cp -R storage public_html/
cp .env public_html/

# Aller dans public_html
cd public_html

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

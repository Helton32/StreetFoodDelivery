#!/bin/bash

# Mode strict et verbeux
set -ex

# Créer explicitement le dossier ici_html
mkdir -p ici_html

# Copier le contenu du dossier public dans ici_html
cp -R public/* ici_html/

# Copier index.php à la racine de ici_html
cp index.php ici_html/

# Copier les fichiers et dossiers essentiels
cp -R vendor ici_html/
cp -R bootstrap ici_html/
cp -R config ici_html/
cp -R routes ici_html/
cp -R app ici_html/
cp -R resources ici_html/
cp -R storage ici_html/
cp .env ici_html/

# Se déplacer dans ici_html
cd ici_html

# Créer les répertoires essentiels
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p bootstrap/cache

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

# Message de succès
echo "Déploiement terminé avec succès !"

# Lister le contenu pour vérification
ls -la

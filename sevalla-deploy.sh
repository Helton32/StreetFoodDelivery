#!/bin/bash

# Mode strict et verbeux
set -ex

# Afficher le contenu du répertoire courant
pwd
ls -la

# Créer explicitement le dossier ici_html
mkdir -p ici_html

# Copier tous les fichiers dans ici_html
cp -R * ici_html/

# Copier tous les fichiers cachés dans ici_html
cp -R .* ici_html/ 2>/dev/null || true

# Se déplacer dans ici_html
cd ici_html

# Supprimer certains fichiers/dossiers inutiles
rm -rf .git
rm -rf node_modules
rm -rf vendor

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

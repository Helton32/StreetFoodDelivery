#!/bin/bash

# Mode strict et verbeux
set -ex

# Créer public_html et copier tous les fichiers
mkdir -p public_html
cp -R . public_html/
cp -R .* public_html/ 2>/dev/null || true

# Forcer le déplacement dans public_html
cd public_html || { echo "ERREUR CRITIQUE : Impossible d'entrer dans public_html"; exit 1; }

# Vérifier le contenu
ls -la

# Supprimer certains fichiers/dossiers inutiles
rm -rf .git 2>/dev/null || true
rm -rf node_modules 2>/dev/null || true
rm -rf vendor 2>/dev/null || true

# Créer les répertoires essentiels
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p bootstrap/cache

# Préparer le .env
if [ ! -f .env ]; then
    cp .env.example .env || true
fi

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

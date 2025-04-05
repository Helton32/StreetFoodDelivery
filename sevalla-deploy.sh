#!/bin/bash

# Mode strict et verbeux
set -ex

# Créer public_html et copier tous les fichiers
mkdir -p public_html

# Copier tous les fichiers essentiels
cp -R vendor public_html/
cp -R bootstrap public_html/
cp -R config public_html/
cp -R routes public_html/
cp -R app public_html/
cp -R resources public_html/
cp -R storage public_html/
cp -R public/* public_html/
cp index.php public_html/
cp .env public_html/

# Se déplacer dans public_html
cd public_html

# Créer un fichier de débogage
cat > debug_info.txt << EOL
Informations de déploiement :
----------------------------
Date : $(date)
Répertoire courant : $(pwd)
Contenu du répertoire : 
$(ls -la)

Vérification des fichiers essentiels :
- index.php existe : $([ -f index.php ] && echo "Oui" || echo "Non")
- vendor existe : $([ -d vendor ] && echo "Oui" || echo "Non")
- bootstrap/app.php existe : $([ -f bootstrap/app.php ] && echo "Oui" || echo "Non")
- .env existe : $([ -f .env ] && echo "Oui" || echo "Non")
EOL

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

#!/bin/bash

# Mode strict : arrêter en cas d'erreur
set -e

# Afficher les commandes exécutées
set -x

# S'assurer que nous sommes à la racine du projet
PROJECT_ROOT=$(pwd)

# Créer explicitement le dossier public_html
mkdir -p public_html

# Nettoyer complètement public_html
rm -rf public_html/*

# Copier tous les fichiers nécessaires dans public_html
cp -R . public_html/

# Supprimer certains fichiers/dossiers inutiles ou potentiellement problématiques
rm -rf public_html/.git
rm -rf public_html/node_modules
rm -rf public_html/vendor

# Réinstaller les dépendances dans public_html
cd public_html

# Installer Composer si nécessaire
if ! command -v composer &> /dev/null
then
    echo "Composer non trouvé. Installation..."
    php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
    php composer-setup.php
    php -r "unlink('composer-setup.php');"
    mv composer.phar /usr/local/bin/composer
    chmod +x /usr/local/bin/composer
fi

# Installer les dépendances Composer
composer install --no-interaction --no-dev --prefer-dist

# Installer les dépendances NPM
npm install
npm run build

# Créer les répertoires essentiels avec les bonnes permissions
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p bootstrap/cache

# Définir les permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chmod -R 755 public
chmod -R 755 vendor

# Générer la clé d'application
php artisan key:generate

# Nettoyer les caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Créer un .htaccess personnalisé
cat > .htaccess << EOL
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Gérer l'en-tête Authorization
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Rediriger les barres obliques
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Envoyer les requêtes au contrôleur frontal
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
EOL

echo "Déploiement terminé avec succès !"

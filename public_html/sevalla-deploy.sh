#!/bin/bash

# Afficher les commandes exécutées et leurs erreurs
set -x

# Aller à la racine du projet
cd ..

# Créer explicitement le dossier public_html s'il n'existe pas
mkdir -p public_html

# Nettoyer le dossier public_html
rm -rf public_html/*

# Copier les fichiers essentiels
cp -R public public_html/
cp -R vendor public_html/
cp -R bootstrap public_html/
cp -R config public_html/
cp -R routes public_html/
cp -R app public_html/
cp -R resources public_html/
cp -R storage public_html/

# Copier index.php à la racine
cp index.php public_html/index.php

# Créer les dossiers manquants et définir les permissions
mkdir -p public_html/storage/framework/cache
mkdir -p public_html/storage/framework/sessions
mkdir -p public_html/storage/framework/views
mkdir -p public_html/bootstrap/cache

# Définir les permissions
chmod -R 755 public_html/storage
chmod -R 755 public_html/bootstrap/cache
chmod -R 755 public_html/public
chmod -R 755 public_html/vendor

# Copier le .env
cp .env public_html/.env

# Vérifier et installer PHP si nécessaire
if ! command -v php &> /dev/null
then
    echo "PHP not found. Attempting to install..."
    # Utilisez le gestionnaire de paquets approprié
    if command -v apt-get &> /dev/null
    then
        sudo apt-get update
        sudo apt-get install -y php php-cli php-mbstring php-xml php-curl php-zip
    elif command -v yum &> /dev/null
    then
        sudo yum install -y php php-cli php-mbstring php-xml php-curl php-zip
    elif command -v brew &> /dev/null
    then
        brew install php
    else
        echo "Cannot install PHP automatically. Please install PHP manually."
        exit 1
    fi
fi

# Installer Composer si nécessaire
if ! command -v composer &> /dev/null
then
    echo "Composer not found. Installing..."
    php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
    php composer-setup.php
    php -r "unlink('composer-setup.php');"
    mv composer.phar /usr/local/bin/composer
    chmod +x /usr/local/bin/composer
fi

# Se déplacer dans public_html
cd public_html

# Installer les dépendances Composer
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

# Ajouter un .htaccess personnalisé
cat > .htaccess << EOL
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
EOL

echo "Déploiement terminé avec succès !"

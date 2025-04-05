#!/bin/bash

# Afficher les commandes exécutées et leurs erreurs
set -x

# Vérifier et installer PHP si nécessaire
if ! command -v php &> /dev/null
then
    echo "PHP not found. Attempting to install..."
    # Utilisez le gestionnaire de paquets approprié à votre environnement
    # Exemple pour différentes distributions :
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

# Créer explicitement le dossier public_html s'il n'existe pas
mkdir -p public_html

# Nettoyer le dossier public_html
rm -rf public_html/*

# Copier le dossier public dans public_html
cp -R public/* public_html/

# Copier index.php à la racine
cp index.php public_html/index.php

# Copier le reste des fichiers essentiels
cp -R vendor public_html/
cp -R bootstrap public_html/
cp -R config public_html/
cp -R routes public_html/
cp -R app public_html/
cp -R resources public_html/
cp -R storage public_html/

# Créer le dossier storage/framework si nécessaire
mkdir -p public_html/storage/framework

# Copier le .env
cp .env public_html/.env

# Vérifier et installer Composer si nécessaire
if ! command -v composer &> /dev/null
then
    echo "Composer not found. Installing..."
    php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
    php composer-setup.php
    php -r "unlink('composer-setup.php');"
    mv composer.phar /usr/local/bin/composer
    chmod +x /usr/local/bin/composer
fi

# Vérifier et installer Node.js et npm si nécessaire
if ! command -v node &> /dev/null
then
    echo "Node.js not found. Installing..."
    # Utilisez nvm ou le gestionnaire de paquets
    curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.39.3/install.sh | bash
    source ~/.bashrc
    nvm install node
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

echo "Déploiement terminé avec succès !"

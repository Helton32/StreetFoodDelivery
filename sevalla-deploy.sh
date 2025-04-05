#!/bin/bash

# Mode strict et verbeux
set -e

# Afficher les informations de débogage
echo "Début du déploiement"
pwd
ls -la

# Vérifier et installer PHP si nécessaire
if ! command -v php &> /dev/null; then
    echo "PHP non trouvé. Tentative d'installation..."
    
    # Détection du gestionnaire de paquets
    if command -v apt-get &> /dev/null; then
        sudo apt-get update
        sudo apt-get install -y php php-cli php-mbstring php-xml php-curl php-zip
    elif command -v yum &> /dev/null; then
        sudo yum install -y php php-cli php-mbstring php-xml php-curl php-zip
    elif command -v brew &> /dev/null; then
        brew install php
    else
        echo "Impossible d'installer PHP automatiquement. Merci de l'installer manuellement."
        exit 1
    fi
fi

# Vérifier PHP après installation
php -v

# Créer les répertoires essentiels
mkdir -p vendor
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p bootstrap/cache

# Copier les fichiers essentiels
cp -R public/* .
cp index.php .

# Vérifier et installer Composer
if ! command -v composer &> /dev/null; then
    echo "Composer non trouvé. Installation..."
    php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
    php composer-setup.php
    php -r "unlink('composer-setup.php');"
    mv composer.phar /usr/local/bin/composer
    chmod +x /usr/local/bin/composer
fi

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
echo "Contenu final :"
ls -la

echo "Déploiement terminé avec succès !"

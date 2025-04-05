#!/bin/bash

# Mode strict : arrêter en cas d'erreur
set -e

# Afficher les commandes exécutées
set -x

# Vérifier l'installation de PHP
check_php_installation() {
    echo "Vérification de l'installation de PHP..."
    
    # Essayer de trouver PHP
    PHP_PATH=$(which php)
    
    if [ -z "$PHP_PATH" ]; then
        echo "ERREUR CRITIQUE : PHP n'est pas installé !"
        echo "Instructions d'installation :"
        echo "- Pour Ubuntu/Debian : sudo apt-get update && sudo apt-get install -y php php-cli php-mbstring php-xml php-curl php-zip"
        echo "- Pour CentOS/RHEL : sudo yum install -y php php-cli php-mbstring php-xml php-curl php-zip"
        echo "- Pour macOS avec Homebrew : brew install php"
        echo "- Pour Windows : Téléchargez et installez PHP depuis php.net"
        exit 1
    fi
    
    # Vérifier la version de PHP
    PHP_VERSION=$(php -v | head -n 1 | cut -d " " -f 2)
    echo "PHP version détectée : $PHP_VERSION"
    
    # Vérifier les extensions requises
    REQUIRED_EXTENSIONS=("mbstring" "xml" "curl" "zip")
    for ext in "${REQUIRED_EXTENSIONS[@]}"; do
        if ! php -m | grep -q "$ext"; then
            echo "Extension PHP manquante : $ext"
        fi
    done
}

# Exécuter la vérification PHP
check_php_installation

# S'assurer que nous sommes à la racine du projet
PROJECT_ROOT=$(pwd)

# Créer explicitement le dossier public_html
mkdir -p public_html

# Nettoyer complètement public_html
rm -rf public_html/*

# Copier tous les fichiers du projet dans public_html
cp -R . public_html/

# Nettoyer certains dossiers inutiles
rm -rf public_html/.git
rm -rf public_html/node_modules
rm -rf public_html/vendor

# Aller dans public_html
cd public_html

# Installer Composer
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php
php -r "unlink('composer-setup.php');"
mv composer.phar /usr/local/bin/composer
chmod +x /usr/local/bin/composer

# Installer les dépendances
composer install --no-interaction --no-dev --prefer-dist
npm install
npm run build

# Créer les répertoires essentiels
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
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
EOL

echo "Déploiement terminé avec succès !"

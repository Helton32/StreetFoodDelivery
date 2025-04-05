#!/bin/bash

# Mode strict et verbeux
set -x

# Rapport détaillé
generate_deployment_report() {
    echo "=== RAPPORT DE DÉPLOIEMENT ==="
    echo "Date : $(date)"
    echo "\n--- Informations système ---"
    uname -a
    echo "\n--- Répertoire de travail ---"
    pwd
    echo "\n--- Contenu du répertoire ---"
    ls -la
    echo "\n--- Variables d'environnement pertinentes ---"
    env | grep -E "HOME|PWD|PATH"
    echo "\n=== FIN DU RAPPORT ==="
}

# Gestionnaire d'erreurs
error_handler() {
    echo "ERREUR DURANT LE DÉPLOIEMENT"
    generate_deployment_report
    exit 1
}

# Activer le gestionnaire d'erreurs
trap error_handler ERR

# Créer explicitement public_html à la racine
cd /
mkdir -p /public_html

# Revenir au répertoire de déploiement
cd "$OLDPWD"

# Copier tous les fichiers dans public_html
cp -R . /public_html/

# Se déplacer dans public_html
cd /public_html

# Vérifier PHP et ses extensions
if ! command -v php &> /dev/null; then
    echo "PHP non trouvé. Installation en cours..."
    if command -v apt-get &> /dev/null; then
        sudo apt-get update
        sudo apt-get install -y php php-cli php-mbstring php-xml php-curl php-zip
    elif command -v yum &> /dev/null; then
        sudo yum install -y php php-cli php-mbstring php-xml php-curl php-zip
    fi
fi

# Vérifier Composer
if ! command -v composer &> /dev/null; then
    php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
    php composer-setup.php
    php -r "unlink('composer-setup.php');"
    mv composer.phar /usr/local/bin/composer
    chmod +x /usr/local/bin/composer
fi

# Créer les répertoires essentiels
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p bootstrap/cache

# Installer les dépendances
composer install --no-interaction --no-dev
npm install
npm run build

# Générer la clé d'application
php artisan key:generate

# Nettoyer les caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Créer un .htaccess minimal
cat > .htaccess << EOL
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
EOL

# Générer un rapport final
generate_deployment_report

echo "Déploiement terminé avec succès !"

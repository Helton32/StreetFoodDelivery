#!/bin/sh

# Mode strict et verbeux
set -ex

# Créer explicitement public_html
mkdir -p public_html

# Copier tous les fichiers du projet
cp -R public/* public_html/
cp index.php public_html/
cp -R vendor public_html/
cp -R bootstrap public_html/
cp -R config public_html/
cp -R routes public_html/
cp -R app public_html/
cp -R resources public_html/
cp -R storage public_html/

# Créer un .env minimal si absent
if [ ! -f .env ]; then
    cat > .env << EOL
APP_NAME=Laravel
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=http://localhost
EOL
fi

# Copier .env
cp .env public_html/

# Se déplacer dans public_html
cd public_html

# Installer les dépendances npm
npm install
npm run build

# Créer un script d'installation PHP/Composer
cat > install_php_composer.sh << 'EOL'
#!/bin/sh
# Télécharger PHP et Composer directement si possible
if command -v wget > /dev/null; then
    # Télécharger PHP (supposant une version compatible)
    wget https://packages.php.net/php-7.4.tar.gz
    tar -xzf php-7.4.tar.gz
    
    # Télécharger Composer
    php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
    php composer-setup.php
    php -r "unlink('composer-setup.php');"
    mv composer.phar composer
    chmod +x composer
else
    echo "Impossible d'installer PHP et Composer automatiquement"
    exit 1
fi
EOL

chmod +x install_php_composer.sh
./install_php_composer.sh || true

# Générer un index de secours
cat > index.php << 'EOL'
<?php
echo "Déploiement en cours, veuillez patienter.";
EOL

# Créer un .htaccess minimal
cat > .htaccess << 'EOL'
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
EOL

echo "Déploiement minimal terminé !"

#!/bin/bash

# Mode strict et verbeux
set -ex

# Variables
BASE_DIR=$(pwd)
PUBLIC_DIR="${BASE_DIR}/public_html"

# Nettoyer le répertoire public_html s'il existe
if [ -d "$PUBLIC_DIR" ]; then
    rm -rf "$PUBLIC_DIR"
fi

# Créer public_html
mkdir -p "$PUBLIC_DIR"

# Copier tous les fichiers essentiels dans la structure Laravel standard
cp -R vendor "$PUBLIC_DIR/"
cp -R bootstrap "$PUBLIC_DIR/"
cp -R config "$PUBLIC_DIR/"
cp -R routes "$PUBLIC_DIR/"
cp -R app "$PUBLIC_DIR/"
cp -R resources "$PUBLIC_DIR/"
cp -R storage "$PUBLIC_DIR/"
cp -R database "$PUBLIC_DIR/"

# Créer le répertoire public dans public_html
mkdir -p "$PUBLIC_DIR/public"

# Copier le contenu du dossier public 
cp -R public/* "$PUBLIC_DIR/public/"

# Copier les fichiers essentiels
cp artisan "$PUBLIC_DIR/"
cp composer.json "$PUBLIC_DIR/"
cp composer.lock "$PUBLIC_DIR/"

# Utiliser .env.sevalla comme .env
cp .env.sevalla "$PUBLIC_DIR/.env"

# Se déplacer dans public_html
cd "$PUBLIC_DIR"

# Créer les répertoires essentiels avec bonnes permissions
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p bootstrap/cache

# S'assurer que les répertoires ont les bonnes permissions
find storage -type d -exec chmod 755 {} \;
find bootstrap/cache -type d -exec chmod 755 {} \;
chmod -R 755 public

# Créer index.php à la racine pour rediriger vers public/index.php
cat > index.php << EOL
<?php
/**
 * Redirect to the public directory
 */
header('Location: public/');
exit;
EOL

# Ajouter un .htaccess à la racine pour diriger vers public
cat > .htaccess << EOL
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
EOL

# Créer/Mettre à jour le .htaccess dans public
cat > public/.htaccess << EOL
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Vérifier si PHP est activé
    <IfModule !mod_php7.c>
        <IfModule !mod_php.c>
            # Aucun module PHP - utiliser le handler
            AddHandler application/x-httpd-php .php
        </IfModule>
    </IfModule>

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

# Force PHP execution
cat > public/.user.ini << EOL
engine = On
display_errors = On
zend_extension = opcache.so
opcache.enable = 1
EOL

# Message de succès
echo "Déploiement terminé avec succès !"

# Lister le contenu pour vérification
ls -la public/

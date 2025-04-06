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

echo "Copie des fichiers essentiels dans la structure correcte..."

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

# Copier le contenu du dossier public et s'assurer que index.php est correct
cp -R public/* "$PUBLIC_DIR/public/"

# Copier les fichiers essentiels
cp artisan "$PUBLIC_DIR/"
cp composer.json "$PUBLIC_DIR/"
cp composer.lock "$PUBLIC_DIR/"

# Utiliser .env.sevalla comme .env
cp .env.sevalla "$PUBLIC_DIR/.env"

echo "Configuration des répertoires et permissions..."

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
chmod 644 public/*.php
chmod 644 public/.htaccess

echo "Création d'un fichier phpinfo.php pour diagnostiquer les problèmes de PHP..."
# Créer un fichier phpinfo.php pour diagnostiquer les problèmes
cat > public/phpinfo.php << EOL
<?php
// Affiche toutes les informations de PHP
phpinfo();
EOL

echo "Création d'un fichier test.php simple..."
# Créer un fichier test.php simple
cat > public/test.php << EOL
<?php
echo "PHP fonctionne correctement!";
EOL

echo "Création du fichier index.php correctif à la racine..."
# Créer index.php à la racine pour rediriger vers public/index.php
cat > index.php << EOL
<?php
/**
 * Redirect to the public directory
 */
header('Location: public/index.php');
exit;
EOL

echo "Configuration des fichiers .htaccess..."
# Ajouter un .htaccess à la racine pour diriger vers public
cat > .htaccess << EOL
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
<IfModule !mod_rewrite.c>
    # Si mod_rewrite n'est pas disponible, utiliser une redirection PHP
    php_value auto_prepend_file "/var/www/virtual/sevalla.com/public_html/prepend.php"
</IfModule>
EOL

# Créer un fichier de prépend pour la redirection
cat > prepend.php << EOL
<?php
if (strpos(\$_SERVER['REQUEST_URI'], '/public/') === false) {
    header('Location: /public'.\$_SERVER['REQUEST_URI']);
    exit;
}
EOL

# Créer/Mettre à jour le .htaccess dans public - version très complète
cat > public/.htaccess << EOL
# Forcer PHP
<FilesMatch "\.(php)$">
    SetHandler application/x-httpd-php
</FilesMatch>

<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On
    
    # Forcer le serveur à traiter les fichiers .php comme du PHP
    AddType application/x-httpd-php .php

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

# Force PHP execution - configuration de PHP plus complète
cat > public/.user.ini << EOL
engine = On
display_errors = On
zend_extension = opcache.so
opcache.enable = 1
default_mimetype = "text/html"
max_execution_time = 60
memory_limit = 128M
error_reporting = E_ALL
EOL

# Préparer un fichier index.php correct et le mettre dans public
cat > public/index.php << EOL
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Vérification du serveur PHP
if (!function_exists('phpversion')) {
    die('PHP n\'est pas activé sur ce serveur. Veuillez contacter l\'hébergeur.');
}

// Afficher la version PHP pour diagnostic
// echo "PHP Version: " . phpversion() . "<br>";

// Check If The Application Is Under Maintenance
if (file_exists(\$maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require \$maintenance;
}

// Register The Auto Loader
require __DIR__.'/../vendor/autoload.php';

// Run The Application
\$app = require_once __DIR__.'/../bootstrap/app.php';

\$kernel = \$app->make(Kernel::class);

\$response = \$kernel->handle(
    \$request = Request::capture()
)->send();

\$kernel->terminate(\$request, \$response);
EOL

# Message de succès
echo "Déploiement terminé avec succès !"

# Lister le contenu pour vérification
ls -la public/

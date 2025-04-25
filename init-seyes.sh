#!/bin/bash

# Script d'initialisation pour S-Eyes Académie

echo "=== Initialisation du projet S-Eyes Académie ==="
echo ""

# Vérification des prérequis
echo "Vérification des prérequis..."
if ! command -v php &> /dev/null; then
    echo "PHP n'est pas installé. Veuillez l'installer avant de continuer."
    exit 1
fi

if ! command -v composer &> /dev/null; then
    echo "Composer n'est pas installé. Veuillez l'installer avant de continuer."
    exit 1
fi

if ! command -v npm &> /dev/null; then
    echo "NPM n'est pas installé. Veuillez l'installer avant de continuer."
    exit 1
fi

# Installation des dépendances
echo "Installation des dépendances PHP..."
composer install

echo "Installation des dépendances JavaScript..."
npm install

# Configuration de l'environnement
echo "Configuration de l'environnement..."
if [ ! -f .env ]; then
    cp .env.example-seyes .env
    php artisan key:generate
    echo "Fichier .env créé et clé générée."
else
    echo "Le fichier .env existe déjà."
fi

# Demande des informations de base de données
echo ""
echo "Configuration de la base de données:"
read -p "Nom de la base de données (default: seyesacademie): " db_name
db_name=${db_name:-seyesacademie}

read -p "Utilisateur MySQL (default: root): " db_user
db_user=${db_user:-root}

read -p "Mot de passe MySQL: " db_password

read -p "Hôte MySQL (default: 127.0.0.1): " db_host
db_host=${db_host:-127.0.0.1}

# Mise à jour du fichier .env
sed -i "s/DB_DATABASE=.*/DB_DATABASE=$db_name/" .env
sed -i "s/DB_USERNAME=.*/DB_USERNAME=$db_user/" .env
sed -i "s/DB_PASSWORD=.*/DB_PASSWORD=$db_password/" .env
sed -i "s/DB_HOST=.*/DB_HOST=$db_host/" .env

# Configuration Stripe
echo ""
echo "Configuration de Stripe (laissez vide pour configurer plus tard):"
read -p "Clé publique Stripe: " stripe_key
read -p "Clé secrète Stripe: " stripe_secret
read -p "Clé webhook Stripe: " stripe_webhook

if [ ! -z "$stripe_key" ]; then
    sed -i "s/STRIPE_KEY=.*/STRIPE_KEY=$stripe_key/" .env
fi

if [ ! -z "$stripe_secret" ]; then
    sed -i "s/STRIPE_SECRET=.*/STRIPE_SECRET=$stripe_secret/" .env
fi

if [ ! -z "$stripe_webhook" ]; then
    sed -i "s/STRIPE_WEBHOOK_SECRET=.*/STRIPE_WEBHOOK_SECRET=$stripe_webhook/" .env
fi

# Migrations et seeders
echo ""
echo "Exécution des migrations..."
php artisan migrate:fresh

echo "Exécution des seeders..."
php artisan db:seed

# Compilation des assets
echo "Compilation des assets..."
npm run build

echo ""
echo "=== Initialisation terminée ==="
echo "Vous pouvez maintenant démarrer l'application avec: php artisan serve"
echo "Accès admin: admin@seyes-academie.fr (voir mot de passe dans la base de données)"
echo ""

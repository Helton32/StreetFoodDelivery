#!/bin/bash

# Script de configuration du serveur pour Laravel

# Mise à jour du système
sudo apt-get update
sudo apt-get upgrade -y

# Installation d'Apache et des modules nécessaires
sudo apt-get install -y apache2
sudo a2enmod rewrite

# Configuration des permissions
sudo chown -R www-data:www-data /var/www/streetfooddelivery/public_html
sudo chmod -R 755 /var/www/streetfooddelivery/public_html/storage
sudo chmod -R 755 /var/www/streetfooddelivery/public_html/bootstrap/cache

# Créer le Virtual Host
sudo cp apache_laravel_config.conf /etc/apache2/sites-available/streetfooddelivery.conf

# Activer le site
sudo a2ensite streetfooddelivery

# Désactiver le site par défaut
sudo a2dissite 000-default.conf

# Redémarrer Apache
sudo systemctl restart apache2

echo "Configuration Apache terminée pour Laravel"

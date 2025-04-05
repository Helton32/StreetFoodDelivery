#!/bin/bash

# Mode verbeux pour le débogage
set -x

# Afficher l'environnement de déploiement
echo "Informations système :"
pwd
whoami
printenv

# Vérifier l'existence des répertoires
echo "Vérification des répertoires :"
ls -la

# Tenter de créer public_html explicitement
mkdir -p public_html

# Lister le contenu
echo "Contenu après création de public_html :"
ls -la

# Copier les fichiers essentiels
cp -R public/* public_html/ || echo "Erreur de copie du dossier public"
cp index.php public_html/ || echo "Erreur de copie de index.php"

# Vérifier le contenu de public_html
echo "Contenu de public_html :"
ls -la public_html

# Message final
echo "Script de débogage terminé"

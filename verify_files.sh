#!/bin/bash

# Définir le répertoire de base
BASE_DIR="public_html"

# Fichiers à vérifier
FILES_TO_CHECK=(
    "vendor/autoload.php"
    "bootstrap/app.php"
    "index.php"
)

# Couleurs
GREEN='\033[0;32m'
RED='\033[0;31m'
NC='\033[0m' # No Color

echo "Vérification des fichiers dans $BASE_DIR"
echo "-----------------------------------"

# Compteur de fichiers manquants
MISSING_FILES=0

# Vérifier chaque fichier
for file in "${FILES_TO_CHECK[@]}"; do
    if [ -f "$BASE_DIR/$file" ]; then
        echo -e "${GREEN}✓ $file existe${NC}"
    else
        echo -e "${RED}✗ $file MANQUANT${NC}"
        ((MISSING_FILES++))
    fi
done

# Afficher le contenu du répertoire
echo -e "\nContenu du répertoire $BASE_DIR :"
ls -la "$BASE_DIR"

# Résumé
if [ $MISSING_FILES -eq 0 ]; then
    echo -e "\n${GREEN}Tous les fichiers critiques sont présents !${NC}"
else
    echo -e "\n${RED}$MISSING_FILES fichier(s) critique(s) manquant(s)${NC}"
fi

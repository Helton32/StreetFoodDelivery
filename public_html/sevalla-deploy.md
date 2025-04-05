# Instructions pour le déploiement Sevalla

## Installation et configuration

1. Clonez ce dépôt sur votre hébergement Sevalla ou importez-le via FTP/SFTP.
2. Créez une base de données MySQL dans le panneau de contrôle de Sevalla.
3. Copiez le fichier `.env.sevalla` en `.env` et mettez à jour les informations suivantes:
   - Votre APP_KEY (générez-en une avec `php artisan key:generate`)
   - Votre URL de site (APP_URL)
   - Vos informations de base de données
   - Vos clés API Stripe

## Post-déploiement

Exécutez les commandes suivantes (via SSH ou en créant un script PHP temporaire):

```bash
# Installation des dépendances
composer install --no-dev --optimize-autoloader

# Migration des tables
php artisan migrate --force

# Optimisation
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Permissions des fichiers

Assurez-vous que les permissions sont correctement définies:

```bash
chmod -R 755 /chemin/vers/votre/application
chmod -R 777 /chemin/vers/votre/application/storage
chmod -R 777 /chemin/vers/votre/application/bootstrap/cache
```

## Configuration de Stripe

Mettez à jour l'URL du webhook dans votre tableau de bord Stripe pour qu'il pointe vers:
```
https://votre-domaine.com/webhook/stripe
```

## Résolution des problèmes courants

- Si vous rencontrez des erreurs 500, vérifiez les logs dans le dossier `storage/logs`.
- Si les assets (CSS/JS) ne se chargent pas, vérifiez que les chemins sont corrects.
- Si vous ne pouvez pas écrire dans les dossiers `storage` ou `bootstrap/cache`, vérifiez les permissions.

# Déploiement sur Sevalla - Solution Alternative

Si la solution standard ne fonctionne pas (erreur 404), cette solution alternative utilise un sous-dossier `public_html` pour contourner les limitations d'hébergement partagé.

## Structure de l'application

```
/
|-- index.php (script de redirection)
|-- .htaccess (règles de redirection)
|-- public_html/
    |-- index.php (point d'entrée Laravel modifié)
    |-- .htaccess (règles de réécriture Laravel)
    |-- css/
    |-- js/
    |-- ...
|-- app/
|-- bootstrap/
|-- config/
|-- ...
```

## Étapes de déploiement

1. **Transférer tous les fichiers** sur Sevalla via FTP ou Git

2. **Configurer la base de données** dans le panneau de contrôle de Sevalla
   - Créer une nouvelle base de données
   - Noter les informations de connexion (hôte, nom, utilisateur, mot de passe)

3. **Configurer le fichier .env**
   - Copier `.env.sevalla` vers `.env`
   - Mettre à jour les paramètres de base de données
   - Définir APP_URL avec votre domaine
   - Définir APP_KEY (ou exécuter `php artisan key:generate`)

4. **Vérifier l'installation** avec les outils de diagnostic
   - Accéder à `votre-domaine.com/test.php` pour vérifier que PHP fonctionne
   - Accéder à `votre-domaine.com/db-test.php?host=localhost&db=NOM_DB&user=UTILISATEUR&pass=MOT_DE_PASSE` pour tester la connexion à la base de données
   - Accéder à `votre-domaine.com/artisan-test.php?token=secret_debug_token` pour exécuter des commandes Artisan

5. **Exécuter les migrations**
   - Utiliser `artisan-test.php` avec l'action `migrate`
   - Ou exécuter les migrations via SSH si disponible: `php artisan migrate --force`

6. **Vérifier les permissions**
   ```bash
   chmod -R 755 /chemin/vers/application
   chmod -R 777 /chemin/vers/application/storage
   chmod -R 777 /chemin/vers/application/bootstrap/cache
   ```

7. **Configurer Stripe**
   - Mettre à jour l'URL du webhook Stripe pour qu'il pointe vers `votre-domaine.com/webhook/stripe`

8. **Supprimer les fichiers de diagnostic** après utilisation
   - `test.php`
   - `db-test.php`
   - `artisan-test.php`

## Explication du fonctionnement

1. L'utilisateur accède à `votre-domaine.com`
2. Le fichier `.htaccess` à la racine redirige vers `public_html/`
3. Dans `public_html/`, le fichier `.htaccess` gère les règles de réécriture Laravel
4. Le fichier `index.php` dans `public_html/` charge l'application à partir des dossiers parents

## Résolution des problèmes courants

- **Erreur 404**: Vérifiez que les fichiers `.htaccess` sont bien présents et que le module `mod_rewrite` est activé
- **Erreur 500**: Vérifiez les logs dans `storage/logs/laravel.log`
- **Problèmes de base de données**: Utilisez `db-test.php` pour diagnostiquer
- **Problèmes de configuration**: Utilisez `artisan-test.php` pour nettoyer et reconstruire le cache

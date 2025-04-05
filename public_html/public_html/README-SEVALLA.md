# StreetFood Delivery - Version Sevalla

Ce dépôt contient une version adaptée de l'application StreetFood Delivery spécifiquement configurée pour un déploiement sur l'hébergement Sevalla.

## Principales adaptations

1. **Structure des fichiers** : Le contenu du dossier `public` a été déplacé à la racine pour s'adapter aux contraintes d'hébergement de Sevalla.
2. **Protection des dossiers** : Des fichiers `.htaccess` ont été ajoutés dans les dossiers sensibles pour empêcher l'accès direct.
3. **Configuration HTTPS** : Le service provider a été mis à jour pour forcer HTTPS en production.
4. **Fichier d'environnement** : Un fichier `.env.sevalla` est fourni comme modèle pour la configuration de production.

## Déploiement

Consultez le fichier `sevalla-deploy.md` pour des instructions détaillées sur le déploiement.

## Configuration des tâches planifiées

Si votre application utilise des tâches planifiées, consultez le fichier `sevalla-cron.md` pour les configurer.

## Branche principale

Cette branche (`SevL`) est spécifique au déploiement sur Sevalla. La branche `main` contient la version standard de l'application configurée pour un déploiement traditionnel.

## Support

En cas de problème avec le déploiement, consultez d'abord les fichiers de documentation fournis. Si le problème persiste, consultez la documentation officielle de Sevalla ou contactez leur support.

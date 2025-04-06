# Configuration de déploiement StreetFoodDelivery sur Sevalla

Ce document explique la configuration de déploiement pour le projet StreetFoodDelivery sur la plateforme Sevalla.

## Structure du déploiement

Le script `sevalla-deploy.sh` configure l'application avec la structure suivante :

```
public_html/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/        # Point d'entrée du site web
├── resources/
├── routes/
├── storage/
├── vendor/
├── .env           # Copié depuis .env.sevalla
├── .htaccess      # Redirige vers public/
├── artisan
└── index.php      # Redirige vers public/
```

## Configuration Sevalla

Dans le tableau de bord Sevalla, les paramètres suivants doivent être configurés :

1. **Répertoire racine** : `/public_html/public`
2. **Commande de construction** : `./sevalla-deploy.sh`
3. **Version PHP** : 8.1 ou supérieure
4. **Activer le déploiement automatique** : Oui

## Note importante

Si le site affiche le code source PHP au lieu d'exécuter l'application, cela peut être dû à :

1. Un module PHP non chargé sur le serveur
2. Des permissions incorrectes
3. Un problème avec la configuration Apache/Nginx

Le script de déploiement tente de résoudre ces problèmes en :
- Définissant les permissions appropriées
- Ajoutant un fichier `.user.ini` pour configurer PHP
- Améliorant le fichier `.htaccess` pour s'assurer que PHP est correctement traité

## Dépannage

Si des problèmes persistent après le déploiement :

1. Vérifiez les journaux de déploiement Sevalla
2. Examinez les journaux dans `/tmp/laravel_deployment.log`
3. Contactez le support Sevalla pour vérifier que PHP est correctement activé sur votre compte

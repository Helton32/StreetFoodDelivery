# S-EYES ACADÉMIE - Plateforme de Services et Formations

Ce projet est une application web Laravel pour S-Eyes Académie, un centre de formation et institut de beauté. Il permet la réservation de services de beauté et l'inscription à des formations professionnelles, avec paiement en ligne via Stripe.

## Fonctionnalités principales

- Catalogue de services de beauté et de formations
- Système de panier et réservation en ligne
- Paiement sécurisé via Stripe
- Espace client avec historique des commandes
- Interface d'administration pour la gestion des commandes

## Installation

### Prérequis
- PHP 8.1 ou supérieur
- Composer
- MySQL
- NPM

### Étapes d'installation

1. **Cloner le dépôt**
   ```bash
   git clone [url-du-repo] seyesacademie
   cd seyesacademie
   ```

2. **Installer les dépendances PHP**
   ```bash
   composer install
   ```

3. **Installer les dépendances JavaScript**
   ```bash
   npm install
   npm run build
   ```

4. **Configurer l'environnement**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configurer la base de données**
   - Créer une base de données MySQL
   - Modifier les paramètres de connexion dans le fichier .env :
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=seyesacademie
   DB_USERNAME=votre_utilisateur
   DB_PASSWORD=votre_mot_de_passe
   ```

6. **Configurer Stripe**
   - Créer un compte sur [Stripe](https://stripe.com) si ce n'est pas déjà fait
   - Récupérer vos clés d'API dans le tableau de bord Stripe
   - Ajouter ces clés dans le fichier .env :
   ```
   STRIPE_KEY=votre_clé_publique
   STRIPE_SECRET=votre_clé_secrète
   STRIPE_WEBHOOK_SECRET=votre_clé_webhook
   ```

7. **Exécuter les migrations et les seeders**
   ```bash
   php artisan migrate --seed
   ```

8. **Démarrer le serveur local**
   ```bash
   php artisan serve
   ```

9. **Accéder à l'application**
   - URL : http://localhost:8000
   - Admin : admin@seyes-academie.fr (mot de passe généré lors du seeding)

## Structure du projet

### Services et Formations
- Les services sont stockés dans la table `dishes` (renommée conceptuellement en "services")
- Les services sont distingués par le champ `is_formation` : 
  - `false` : services de beauté
  - `true` : formations professionnelles

### Système de paiement
- Intégration complète avec Stripe Checkout
- Webhooks pour la gestion asynchrone des paiements
- Frais de dossier automatiques pour les formations

### Interface d'administration
- Tableau de bord pour la gestion des commandes
- Statistiques de vente
- Export CSV des commandes

## Personnalisation

### Images et contenus
Vous pouvez facilement personnaliser les images et contenus en :
1. Modifiant les seeders dans `database/seeders/ServiceSeeder.php`
2. Utilisant l'interface d'administration pour mettre à jour les services

### Design
Le design utilise Bootstrap 5 et peut être personnalisé via :
- Les fichiers CSS dans `resources/css`
- Les variables de couleur dans chaque template (recherchez `:root` pour les variables CSS)

## Déploiement en production

### Prérequis
- Serveur web (Apache/Nginx)
- PHP 8.1+
- MySQL
- SSL activé (obligatoire pour Stripe)

### Étapes de déploiement
1. Configurer le serveur web pour pointer vers le dossier `public/`
2. Mettre à jour les variables d'environnement en mode production
3. Configurer le webhook Stripe avec l'URL de production
4. Exécuter `php artisan optimize` pour optimiser les performances

### Sécurité
- Assurez-vous que le dossier `storage/` est correctement configuré avec les permissions
- Vérifiez que seul le dossier `public/` est accessible via le web
- Configurez un pare-feu et des règles de sécurité sur votre serveur

## Maintenance

### Mises à jour
```bash
git pull
composer install
php artisan migrate
php artisan optimize
npm run build
```

### Sauvegardes
Il est recommandé de mettre en place des sauvegardes régulières de :
- La base de données
- Le dossier `storage/app/` qui contient les fichiers téléchargés

## Aide et support

Pour toute question ou assistance, contactez le développeur :
[Votre nom/email]

---

© 2025 S-Eyes Académie - Tous droits réservés

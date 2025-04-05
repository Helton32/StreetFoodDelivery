<?php
/**
 * Ce fichier permet d'exécuter quelques commandes Laravel sans CLI
 * ATTENTION: NE PAS UTILISER EN PRODUCTION, C'EST UN FICHIER DE DIAGNOSTIC UNIQUEMENT
 * Supprimez ce fichier après avoir résolu les problèmes
 */

echo "<h1>Diagnostic Laravel</h1>";

// Se protéger avec un token simple
$token = $_GET['token'] ?? '';
$expected_token = 'secret_debug_token'; // Changez ceci pour votre propre token

if ($token !== $expected_token) {
    echo "<p>Accès non autorisé. Utilisez un token valide.</p>";
    exit;
}

// Fonction pour exécuter une commande Artisan
function runArtisanCommand($command) {
    echo "<h2>Exécution de: $command</h2>";
    echo "<pre>";
    
    try {
        // Charger l'autoloader
        require __DIR__.'/vendor/autoload.php';
        
        // Charger l'application
        $app = require_once __DIR__.'/bootstrap/app.php';
        
        // Démarrer le noyau
        $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
        
        // Exécuter la commande
        $status = $kernel->call($command);
        
        // Obtenir la sortie
        $output = $kernel->output();
        
        echo "Status: $status\n\n";
        echo htmlspecialchars($output);
        
    } catch (Exception $e) {
        echo "Erreur: " . $e->getMessage() . "\n";
        echo $e->getTraceAsString();
    }
    
    echo "</pre>";
}

// Action à effectuer
$action = $_GET['action'] ?? '';

echo "<p>PHP version: " . phpversion() . "</p>";

switch ($action) {
    case 'env':
        echo "<h2>Valeurs .env</h2>";
        echo "<pre>";
        var_dump($_ENV);
        echo "</pre>";
        break;
        
    case 'config-clear':
        runArtisanCommand('config:clear');
        break;
        
    case 'config-cache':
        runArtisanCommand('config:cache');
        break;
        
    case 'route-list':
        runArtisanCommand('route:list');
        break;
        
    case 'migrate-status':
        runArtisanCommand('migrate:status');
        break;
        
    case 'migrate':
        runArtisanCommand('migrate --force');
        break;
        
    case 'optimize-clear':
        runArtisanCommand('optimize:clear');
        break;
        
    default:
        echo "<h2>Actions disponibles</h2>";
        echo "<ul>";
        echo "<li><a href='?token=$token&action=env'>Afficher les variables d'environnement</a></li>";
        echo "<li><a href='?token=$token&action=config-clear'>Nettoyer le cache de configuration</a></li>";
        echo "<li><a href='?token=$token&action=config-cache'>Créer le cache de configuration</a></li>";
        echo "<li><a href='?token=$token&action=route-list'>Lister les routes</a></li>";
        echo "<li><a href='?token=$token&action=migrate-status'>Statut des migrations</a></li>";
        echo "<li><a href='?token=$token&action=migrate'>Exécuter les migrations</a></li>";
        echo "<li><a href='?token=$token&action=optimize-clear'>Nettoyer tous les caches</a></li>";
        echo "</ul>";
}

echo "<p><a href='?token=$token'>Retour au menu</a></p>";
echo "<p style='color:red;'><strong>N'OUBLIEZ PAS DE SUPPRIMER CE FICHIER APRÈS UTILISATION!</strong></p>";
?>

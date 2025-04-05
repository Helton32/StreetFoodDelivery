<?php
// Mode de débogage très détaillé
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Journal de débogage global
$log_file = '/tmp/laravel_deployment.log';

// Fonction de journalisation sécurisée
function safe_log($message) {
    global $log_file;
    file_put_contents($log_file, date('[Y-m-d H:i:s] ') . $message . "\n", FILE_APPEND);
}

// Début du journal
safe_log('Début du chargement de l\'application');

// Informations sur l'environnement
safe_log('PHP Version: ' . PHP_VERSION);
safe_log('Script Path: ' . __FILE__);
safe_log('Current Directory: ' . __DIR__);

// Vérifier les fichiers critiques
$critical_files = [
    'vendor/autoload.php',
    'bootstrap/app.php'
];

foreach ($critical_files as $file) {
    $full_path = __DIR__ . '/' . $file;
    safe_log("Vérification du fichier $file : " . (file_exists($full_path) ? 'Présent' : 'MANQUANT'));
}

// Tenter de charger l'application
try {
    // Charger l'autoloader
    if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
        throw new Exception('Autoloader manquant');
    }
    require __DIR__ . '/vendor/autoload.php';

    // Charger l'application
    if (!file_exists(__DIR__ . '/bootstrap/app.php')) {
        throw new Exception('Fichier app.php manquant');
    }
    $app = require_once __DIR__ . '/bootstrap/app.php';

    // Créer le noyau
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

    // Gérer la requête
    $response = $kernel->handle(
        $request = Illuminate\Http\Request::capture()
    );

    // Envoyer la réponse
    $response->send();

    // Terminer la requête
    $kernel->terminate($request, $response);

    safe_log('Chargement de l\'application réussi');
} catch (Exception $e) {
    // Journal de l'exception
    safe_log('ERREUR CRITIQUE : ' . $e->getMessage());
    safe_log('Trace : ' . $e->getTraceAsString());

    // Réponse d'erreur
    http_response_code(500);
    echo "Erreur critique lors du chargement de l'application : " . $e->getMessage();
}

// Fin du journal
safe_log('Fin du chargement de l\'application');

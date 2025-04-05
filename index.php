<?php
// Activer tous les rapports d'erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Fonction de débogage
function debug_laravel_path() {
    $debug_file = __DIR__ . '/laravel_debug.log';
    $debug_info = [
        'Script Path' => __FILE__,
        'Current Directory' => __DIR__,
        'PHP Version' => PHP_VERSION,
        'Server API' => PHP_SAPI,
        'Required Files' => [
            'vendor/autoload.php' => file_exists(__DIR__ . '/vendor/autoload.php'),
            'bootstrap/app.php' => file_exists(__DIR__ . '/bootstrap/app.php')
        ]
    ];

    file_put_contents($debug_file, print_r($debug_info, true));
}

// Appeler la fonction de débogage
debug_laravel_path();

// Vérifier les fichiers critiques
$critical_files = [
    __DIR__ . '/vendor/autoload.php',
    __DIR__ . '/bootstrap/app.php'
];

$missing_files = array_filter($critical_files, function($file) {
    return !file_exists($file);
});

if (!empty($missing_files)) {
    http_response_code(500);
    die("Erreur critique : Fichiers manquants : " . implode(', ', $missing_files));
}

// Inclure l'autoloader de Composer
require __DIR__ . '/vendor/autoload.php';

// Importer les classes nécessaires
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

// Définir le point de départ
define('LARAVEL_START', microtime(true));

try {
    // Charger l'application
    $app = require_once __DIR__ . '/bootstrap/app.php';

    // Créer le noyau
    $kernel = $app->make(Kernel::class);

    // Gérer la requête
    $response = $kernel->handle(
        $request = Request::capture()
    );

    // Envoyer la réponse
    $response->send();

    // Terminer la requête
    $kernel->terminate($request, $response);
} catch (Exception $e) {
    // Journaliser toute exception
    file_put_contents(__DIR__ . '/laravel_exception.log', $e->getMessage() . "\n" . $e->getTraceAsString());
    
    http_response_code(500);
    die("Erreur interne de l'application : " . $e->getMessage());
}

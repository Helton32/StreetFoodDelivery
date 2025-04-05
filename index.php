<?php

// Débogage : afficher toutes les erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Vérifier l'existence des fichiers essentiels
$requiredFiles = [
    'vendor/autoload.php',
    'bootstrap/app.php'
];

$missingFiles = [];
foreach ($requiredFiles as $file) {
    if (!file_exists(__DIR__ . '/' . $file)) {
        $missingFiles[] = $file;
    }
}

if (!empty($missingFiles)) {
    die("Fichiers manquants : " . implode(', ', $missingFiles));
}

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Journalisation des chemins
file_put_contents(__DIR__ . '/laravel_paths.log', 
    "Base path: " . __DIR__ . "\n" .
    "Autoload path: " . __DIR__ . "/vendor/autoload.php\n" .
    "App path: " . __DIR__ . "/bootstrap/app.php\n"
);

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
*/

if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
*/

require __DIR__.'/vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
*/

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);

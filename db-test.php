<?php
// Pour tester la connexion à la base de données sur Sevalla

// Récupérer les paramètres de connexion depuis $_GET pour des tests rapides
// ATTENTION: Ne pas utiliser en production, c'est juste pour le debug!
$host = $_GET['host'] ?? 'localhost';
$dbname = $_GET['db'] ?? '';
$username = $_GET['user'] ?? '';
$password = $_GET['pass'] ?? '';

echo "<h1>Test de connexion à la base de données</h1>";

if (empty($dbname) || empty($username)) {
    echo "<p>Veuillez fournir les paramètres de connexion dans l'URL:</p>";
    echo "<code>db-test.php?host=localhost&db=nom_base&user=utilisateur&pass=mot_de_passe</code>";
    exit;
}

try {
    // Tenter la connexion PDO
    $dsn = "mysql:host=$host;dbname=$dbname";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    
    $pdo = new PDO($dsn, $username, $password, $options);
    
    echo "<p style='color:green;'>Connexion réussie à la base de données!</p>";
    
    // Vérifier les tables
    $tables = $pdo->query("SHOW TABLES")->fetchAll();
    
    echo "<h2>Tables disponibles:</h2>";
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li>" . reset($table) . "</li>";
    }
    echo "</ul>";
    
    // Test d'une requête sur la table migrations
    if ($pdo->query("SHOW TABLES LIKE 'migrations'")->rowCount() > 0) {
        $migrations = $pdo->query("SELECT * FROM migrations ORDER BY batch DESC")->fetchAll();
        
        echo "<h2>Dernières migrations:</h2>";
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Migration</th><th>Batch</th></tr>";
        
        foreach ($migrations as $migration) {
            echo "<tr>";
            echo "<td>" . $migration['id'] . "</td>";
            echo "<td>" . $migration['migration'] . "</td>";
            echo "<td>" . $migration['batch'] . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    } else {
        echo "<p>La table 'migrations' n'existe pas encore. Vous devez exécuter les migrations Laravel.</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color:red;'>Erreur de connexion: " . $e->getMessage() . "</p>";
}
?>

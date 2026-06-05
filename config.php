<?php
// config.php - Connexion à la base de données
$host = 'localhost';
$dbname = 'oeil_trompe';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connexion réussie"; // Décommenter pour tester
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
<?php
// Paramètres de connexion au serveur MariaDB.
$dsn = 'mysql:host=localhost;dbname=tp10_parc;charset=utf8mb4';
$utilisateur = 'tp10_app';
$motDePasse = 'A_COMPLETER'; // À adapter dans la partie B du TP.

try {
    $pdo = new PDO($dsn, $utilisateur, $motDePasse, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    // Message de diagnostic local, sans afficher le mot de passe.
    $code = $e->errorInfo[1] ?? $e->getCode();
    exit('Connexion à MariaDB impossible (code : ' . htmlspecialchars((string) $code) . '). Vérifier connexion.php.');
}

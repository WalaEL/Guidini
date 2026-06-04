<?php
// includes/db.php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // ← Votre utilisateur MySQL
define('DB_PASS', '');           // ← Votre mot de passe (vide par défaut sur XAMPP)
define('DB_NAME', 'guidini');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    // En production, ne pas afficher le message d'erreur
    die(json_encode(['error' => 'Erreur de connexion à la base de données : ' . $e->getMessage()]));
}
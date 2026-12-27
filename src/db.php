<?php

$host     = 'localhost';
$dbname   = 'mediatheque';
$username = 'root';
$password = '';

// 2. DSN (Data Source Name) : la "phrase d'adresse" qui dit à PDO où se connecter
// charset=utf8mb4 permet de bien gérer les accents (é, è, à...) et les emojis
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

// 3. Options recommandées pour PDO
$options = [
    // En cas d'erreur SQL, PDO lance une exception (facile à attraper avec try/catch)
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    // Retourne les résultats sous forme de tableaux associatifs : $user['username']
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];


// 4. Tentative de connexion sécurisée avec try / catch
try {
    // On crée l'objet $pdo qui nous servira à exécuter toutes nos requêtes SQL
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // Si la connexion échoue (ex: mauvais mot de passe ou MySQL pas encore prêt),
    // on arrête le script et on affiche un message clair.
    error_log("Erreur de connexion à la base de données : " . $e->getMessage());
    die("Impossible de se connecter à la base de données");
}

function e(mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/../html/database.php';

$nom = "Alami";
$prenom = "Sara";
$email = "sara@example.com";
$role = "bibliothecaire";

$password = readline("Mot de passe du compte de test : ");
if ($password === false || strlen($password) < 8) {
    exit("Le mot de passe doit contenir au moins 8 caractères.");
}
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role)
        VALUES (:nom, :prenom, :email, :mot_de_passe, :role)";

try {
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':email' => $email,
        ':mot_de_passe' => $hashedPassword,
        ':role' => $role
    ]);

    echo "Compte créé avec succès !";

} catch (PDOException  $exception) {
    error_log($exception->getMessage());

    if (( $exception->errorInfo[1] ?? null) === 1062) {
        echo "Cet email est déjà utilisé.";
    } else {
        echo "Impossible de créer le compte.";
    }
}
<?php
/**
 * ÉTAPE : Formulaire de connexion + Vérification PDO + Création de la session
 * ---------------------------------------------------------------------------
 * Ce fichier fait deux choses :
 * 1. Traiter le formulaire quand l'utilisateur clique sur "Se connecter" (POST)
 * 2. Afficher le formulaire HTML (GET)
 */

// 1. Toujours démarrer la session en tout premier (avant le moindre HTML !)
session_start();

// 2. Si l'utilisateur est déjà connecté, on le redirige directement vers index.php
if (isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

// 3. On inclut notre fichier de connexion PDO ($pdo devient disponible ici)
require_once 'db.php';

// Variable pour stocker un éventuel message d'erreur à afficher dans le HTML
$error = '';

// 4. On vérifie si le formulaire a été soumis (méthode POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $username =($_POST['username'] ?? '');
    $username=is_string($username) ? trim($username) :'';
    $password = $_POST['password'] ?? '';
    

    // Vérification simple : les deux champs doivent être remplis
    if ($username === '' || !is_string($password) || $password === '') {
        $error = "Veuillez remplir tous les champs.";

    }elseif(!filter_var($username,FILTER_VALIDATE_REGEXP,[
            'options' => [
                'regexp' => "/^[a-zA-Z0-9_]{3,50}$/"
            ]

        ])){
            $error = "Nom d'utilisateur invalide";
        }
     else {
        // 5. REQUÊTE PRÉPARÉE (très important pour la sécurité !)
        // On ne met JAMAIS directement $username dans la requête SQL -> protection contre l'injection SQL.
        // On utilise un paramètre nommé (:username) qui sera envoyé séparément.
        $sql  = "SELECT id, username, password FROM users WHERE username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['username' => $username]);

        // 6. On récupère l'utilisateur trouvé (ou "false" s'il n'existe pas)
        $user = $stmt->fetch();

        // 7. On vérifie que l'utilisateur existe ET que le mot de passe correspond au hash en BDD
        // password_verify() compare le mot de passe tapé ("123456") avec le hash bcrypt stocké en base
        if ($user && password_verify($password, $user['password'])) {

            // Bonne pratique : on régénère l'identifiant de session après une connexion réussie
            session_regenerate_id(true);

            // 8. On enregistre les infos de l'utilisateur dans $_SESSION
            // Ces données resteront accessibles sur toutes les pages du site !
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];

            // 9. Redirection vers la page d'accueil protégée
            header('Location: index.php');
            exit;
        } else {
            // Pour la sécurité, on reste vague : on ne précise pas si c'est le nom ou le mot de passe qui est faux
            $error = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Demo PHP PDO</title>
    <!-- CDN Tailwind CSS : permet de styliser rapidement sans écrire de fichier CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-80">
        <h1 class="text-2xl font-bold text-center mb-6">Connexion</h1>

        <!-- Affichage du message d'erreur uniquement s'il y en a un -->
        <?php if ($error !== ''): ?>
            <!-- htmlspecialchars() protège contre les failles XSS -->
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- method="POST" envoie les données de façon cachée (jamais en GET pour un mot de passe !) -->
        <form  method="POST" action="login.php" class="space-y-4">
            <div>
                <label for="username" class="block text-sm font-medium mb-1">Nom d'utilisateur</label>
                <input type="text" id="username" name="username" required placeholder="ex: amine"
                       class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Mot de passe</label>
                <input type="password" id="password" name="password" required placeholder="••••••"
                       class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 font-medium">
                Se connecter
            </button>
        </form>

        <p class="mt-4 text-xs text-gray-500 text-center">
            Compte de test : <strong>amine</strong> / <strong>123456</strong>
        </p>
    </div>
</body>
</html>

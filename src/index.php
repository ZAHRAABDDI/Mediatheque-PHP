<?php
/**
 * ÉTAPE : Page d'accueil protégée (accès réservé aux utilisateurs connectés)
 * --------------------------------------------------------------------------
 * Si la session existe, on affiche le nom de l'utilisateur.
 * Sinon, on le renvoie vers login.php.
 */

// 1. On démarre (ou récupère) la session existante
session_start();

// 2. PROTECTION DE LA PAGE :
// Si la clé 'username' n'existe pas dans $_SESSION, l'utilisateur n'est pas connecté !
if (!isset($_SESSION['username'])) {
    header('Location: login.php'); // On le redirige vers le formulaire de connexion
    exit;                          // TRÈS IMPORTANT : on arrête l'exécution du script ici
}

// 3. On récupère le nom d'utilisateur stocké dans la session
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Espace Membre</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="assets/tailwind-config.js"></script>
</head>
<body class="bg-cream min-h-screen flex items-center justify-center p-4"> 
    <div class="bg-white p-4 sm:p-8 rounded-lg shadow-md text-center w-full max-w-sm">
        <!-- htmlspecialchars() évite l'exécution de code HTML/JS malveillant (faille XSS) -->
        <h1 class="text-2xl font-bold text-primary mb-3">
            Bienvenue, <?= htmlspecialchars($username) ?> !
        </h1>

        <p class="text-gray-600 mb-6">
                Bienvenue dans votre espace de gestion de la médiathèque.
        </p>
        <a href="catalogue.php" class="block bg-secondary text-white px-5 py-2 rounded-lg hover:bg-primary font-medium mb-3">
            Consulter le catalogue
        </a>
        <!-- Lien vers logout.php pour détruire la session -->
        <a href="logout.php" class="block border border-primary text-primary px-5 py-2 rounded-lg hover:bg-accent font-medium">
            Se déconnecter
        </a>
    </div>
</body>
</html>

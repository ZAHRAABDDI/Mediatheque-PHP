
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $email = is_string($email) ? trim($email) : '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Adresse email invalide.";
    }elseif(!is_string($password) || $password===''){
        echo "Le mot de passe est obligatoire";

    }else{
        echo "Données valides";
    }
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Médiathèque</title>
</head>
<body>

    <h1>Connexion à la médiathèque</h1>

    <form method="POST" action="login.php" novalidate>


        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Se connecter</button>

    </form>

</body>
</html> 
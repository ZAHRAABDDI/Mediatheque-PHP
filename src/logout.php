<?php
/**
 * ÉTAPE : Déconnexion (Logout)
 * ----------------------------
 * Pour déconnecter un utilisateur, on vide puis on détruit sa session,
 * avant de le rediriger vers la page de connexion.
 */

// 1. On récupère la session en cours pour pouvoir la détruire
session_start();

// 2. On vide toutes les variables stockées dans $_SESSION (user_id, username...)
$_SESSION = [];

// 3. On détruit complètement la session côté serveur
session_destroy();

// 4. On redirige l'utilisateur vers le formulaire de connexion
header('Location: login.php');
exit;

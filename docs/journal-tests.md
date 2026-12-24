# Journal de tests manuels

## US-01 — Authentification et déconnexion

| Cas testé | Résultat attendu | Résultat obtenu | Statut |
|---|---|---|---|
| Connexion PDO | Connexion réussie | Connexion réussie | Réussi |
| Échec de connexion PDO | Message d'erreur lisible | Message affiché sans détail technique | Réussi |
| Affichage du formulaire | Formulaire accessible | Formulaire affiché | Réussi |
| Username invalide | Rejet du username | Nom d'utilisateur invalide | Réussi |
| Mot de passe incorrect | Connexion refusée | Message d'erreur affiché | Réussi |
| Utilisateur inexistant | Connexion refusée | Message d'erreur affiché | Réussi |
| Champs vides | Soumission rejetée côté serveur | Veuillez remplir tous les champs | Réussi |
| Identifiants corrects | Connexion réussie | Page d'accueil affichée | Réussi |
| Accès sans authentification | Redirection vers login.php | Redirection effectuée | Réussi |
| Déconnexion | Session détruite et accès refusé | Retour au formulaire de connexion | Réussi |
| Importation de schema.sql | Création des 6 tables | 6 tables créées | Réussi |
| Importation de seed.sql | Insertion des données | Données présentes | Réussi |
| Authentification sur la base de test | Connexion réussie | Page d'accueil affichée | Réussi |
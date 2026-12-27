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

## US-02 — Consulter et rechercher le catalogue

| Cas testé | Résultat attendu | Résultat obtenu | Statut |
|---|---|---|---|
| Consultation du catalogue | Affichage des 20 ouvrages | 20 ouvrages affichés | Réussi |
| Affichage des catégories | Catégories associées aux ouvrages | Catégories affichées | Réussi |
| Recherche par titre (SQL) | Apprendre SQL | 1 ouvrage affiché | Réussi |
| Recherche par auteur (Ahmed Alami) | 2 ouvrages | 2 ouvrages affichés | Réussi |
| Recherche sans résultat | Aucun ouvrage trouvé | Message affiché | Réussi |
| Recherche vide | Affichage de tous les ouvrages | 20 ouvrages affichés | Réussi |
| Recherche avec espaces | Suppression des espaces inutiles | Recherche fonctionnelle | Réussi |
| Test XSS | Aucun script exécuté | Aucun script exécuté | Réussi |
| Test SQL Injection | Aucune modification de la requête | Aucun ouvrage trouvé | Réussi |
| Accès sans session | Redirection vers login.php | Redirection effectuée | Réussi |
| Navigation depuis l'accueil | Accès au catalogue | Catalogue affiché | Réussi |
| Affichage responsive | Interface adaptée aux écrans | Tableau et cartes affichés correctement | Réussi |
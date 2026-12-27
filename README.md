# MédiathèqueConnect

## Présentation du projet

MédiathèqueConnect est une application web interne
permettant aux bibliothécaires de gérer les ouvrages,
les adhérents, les prêts et les retours.

## Technologies utilisées

- PHP 8.1
- MySQL
- PDO
- HTML5
- Tailwind CSS
- Laragon
- Git et GitHub

## Installation du projet

### Prérequis

- Laragon
- PHP 8.1 ou supérieur
- MySQL
- Git

### Cloner le dépôt

```bash
git clone https://github.com/ZAHRAABDDI/Mediatheque-PHP.git
cd Mediatheque-PHP
```

### Démarrer MySQL

Ouvrir Laragon et démarrer le service MySQL.

## Fonctionnalités réalisées

### US-01 — Authentification et déconnexion

- Connexion à MySQL via PDO.
- Authentification par nom d'utilisateur et mot de passe.
- Stockage des mots de passe sous forme hachée.
- Vérification des identifiants avec des requêtes préparées.
- Validation des données côté serveur.
- Gestion des sessions utilisateur.
- Protection des pages privées.
- Déconnexion sécurisée.
- Affichage des messages d'erreur.

### US-02 — Consulter et rechercher le catalogue

- Consultation des ouvrages depuis la base via PDO.
- Utilisation des requêtes préparées.
- Affichage des ouvrages et de leurs catégories.
- Utilisation des jointures LEFT JOIN et GROUP_CONCAT().
- Recherche par titre ou auteur avec $_GET.
- Validation et nettoyage des données saisies.
- Sécurisation de l'affichage avec htmlspecialchars().
- Affichage d'un message en l'absence de résultats.
- Protection du catalogue par session.
- Interface responsive avec Tailwind CSS.
- Affichage sous forme de tableau sur ordinateur
  et de cartes sur mobile et tablette.
- Navigation entre l'accueil et le catalogue.
# Campus Activités — AD-KI-VA

## Présentation du projet

Ce projet a été réalisé en binôme dans le cadre
de notre première année de BTS SIO option SLAM.

L'objectif est de créer un portail permettant aux
étudiants de consulter les activités du campus,
de s'y inscrire et d'organiser leurs propres activités.

## Technologies utilisées

- HTML / CSS
- Bootstrap
- PHP
- MySQL
- PDO
- Git et GitHub

## Fonctionnalités

### Visiteur

- Consulter les activités à venir.
- Filtrer les activités par catégorie.
- Consulter la fiche détaillée d'une activité.
- Consulter le nombre de places restantes.
- Créer un compte et se connecter.

### Participant

- S'inscrire à une activité.
- Consulter ses inscriptions.
- Se désister d'une activité.
- Consulter les activités annulées.

### Organisateur

- Créer une activité.
- Consulter ses propres activités.
- Modifier ses activités.
- Annuler une activité.
- Consulter la liste des participants.

## Installation du projet

### 1. Cloner le dépôt GitHub

```bash
git clone https://github.com/Kilianzer/AD-KI-VA.git
cd AD-KI-VA
```

### 2. Prérequis

- PHP avec l'extension pdo_mysql.
- MySQL ou MariaDB.
- WAMP sous Windows ou MAMP sous macOS.
- Git.
- Une connexion Internet pour charger Bootstrap.

### 3. Installation de la base de données

Démarrer MySQL puis ouvrir phpMyAdmin.

Importer les fichiers SQL dans cet ordre :

1. sql/01_activite.sql
2. sql/02_evolution.sql

Le premier script crée la base campus_activites,
la table activite et les activités de démonstration.

Le deuxième script crée les tables compte,
categorie et inscription, puis complète la table
activite avec les relations nécessaires.

Les activités initiales sont rattachées à un
organisateur de démonstration.

Les catégories disponibles sont :

- Sport
- Informatique
- Culture
- Autre

L'activité 2 appartient à la catégorie Informatique.
L'activité 4 appartient à la catégorie Sport.
Les autres activités initiales appartiennent
à la catégorie Autre.

Le compte de démonstration ne permet pas de se
connecter. Il faut créer un compte depuis le site.

### 4. Configuration de la connexion

Dans le dossier config/, copier le fichier
connexion.exemple.php et renommer la copie :

connexion.local.php

Adapter les paramètres à votre environnement.

```php
<?php

$serveur = "localhost";
$port = "3306";
$nomBDD = "campus_activites";
$utilisateur = "root";
$motDePasse = "";
```

Le port et le mot de passe peuvent être différents
selon votre configuration WAMP ou MAMP.

Le fichier connexion.local.php est ignoré par Git
afin de ne pas publier les identifiants de connexion.

### 5. Lancement du projet

Depuis la racine du projet, lancer la commande :

```bash
php -S 127.0.0.1:8000 -t public
```

Puis ouvrir dans le navigateur :

http://127.0.0.1:8000/

Il est également possible d'utiliser Apache.

Avec WAMP, placer le projet dans le dossier www :

http://localhost/AD-KI-VA/public/index.php

Avec MAMP, placer le projet dans le dossier htdocs :

http://localhost:8888/AD-KI-VA/public/index.php

Les adresses peuvent varier selon les ports utilisés.

## Structure du projet

| Dossier | Description |
|---------|-------------|
| public/ | Pages accessibles aux utilisateurs |
| src/ | Connexion PDO et fichiers PHP communs |
| config/ | Configuration de la base de données |
| sql/ | Scripts de création de la base |
| docs/ | Documentation et suivi du projet |

## Sécurité

Le projet utilise :

- Les requêtes préparées avec PDO.
- Le hachage des mots de passe avec password_hash.
- La vérification avec password_verify.
- Les sessions PHP.
- La validation des données côté serveur.
- La protection des affichages avec htmlspecialchars.
- La vérification des droits des utilisateurs.
- Une contrainte empêchant les doubles inscriptions.

## Tests fonctionnels

Les principaux scénarios à vérifier sont :

- Création d'un compte et connexion.
- Consultation et filtrage du catalogue.
- Consultation d'une activité inexistante.
- Inscription à une activité.
- Refus d'une double inscription.
- Refus d'inscription à une activité complète.
- Désistement et libération d'une place.
- Création et modification d'une activité.
- Refus de modification d'une activité appartenant
  à un autre organisateur.
- Annulation d'une activité.

Les résultats des tests sont à consigner
dans le dossier docs/.

## Gestion du projet avec Git

Le projet est développé en binôme avec Git et GitHub.

La branche principale utilisée est main.

Chaque membre réalise des commits afin de suivre
les modifications apportées au projet.

## Dépôt GitHub

https://github.com/Kilianzer/AD-KI-VA

Projet réalisé dans le cadre du BTS SIO SLAM
2026-2028.
# Dictionnaire des données

## Compte

| Champ | Type | Description | Contrainte |
|---|---|---|---|
| id_compte | INT UNSIGNED | Identifiant du compte | Clé primaire, AUTO_INCREMENT |
| nom | VARCHAR(100) | Nom du membre | NOT NULL |
| prenom | VARCHAR(100) | Prénom du membre | NOT NULL |
| email | VARCHAR(255) | Adresse mail | UNIQUE, NOT NULL |
| mot_de_passe | VARCHAR(255) | Mot de passe haché | NOT NULL |

## Categorie

| Champ | Type | Description | Contrainte |
|---|---|---|---|
| id_categorie | INT UNSIGNED | Identifiant de la catégorie | Clé primaire, AUTO_INCREMENT |
| libelle | VARCHAR(100) | Nom de la catégorie | UNIQUE, NOT NULL |

## Activite

| Champ | Type | Description | Contrainte |
|---|---|---|---|
| id | INT UNSIGNED | Identifiant de l'activité | Clé primaire, AUTO_INCREMENT |
| titre | VARCHAR(120) | Nom de l'activité | NOT NULL |
| description | TEXT | Présentation de l'activité | NOT NULL |
| date_activite | DATETIME | Date et heure | NOT NULL |
| lieu | VARCHAR(120) | Lieu de l'activité | NOT NULL |
| capacite | INT UNSIGNED | Nombre de places | NOT NULL, supérieur à 0 |
| etat | VARCHAR(20) | État de l'activité | NOT NULL, ouverte ou annulee, DEFAULT 'ouverte' |
| id_categorie | INT UNSIGNED | Catégorie de l'activité | Clé étrangère, NOT NULL |
| id_organisateur | INT UNSIGNED | Créateur de l'activité | Clé étrangère, NOT NULL |

## Inscription

| Champ | Type | Description | Contrainte |
|---|---|---|---|
| id_compte | INT UNSIGNED | Membre inscrit | Clé primaire composée, clé étrangère, NOT NULL |
| id_activite | INT UNSIGNED | Activité choisie | Clé primaire composée, clé étrangère, NOT NULL |
| date_inscription | DATETIME | Date de l'inscription | NOT NULL, DEFAULT CURRENT_TIMESTAMP |

La clé primaire composée de id_compte et id_activite
empêche les doubles inscriptions.
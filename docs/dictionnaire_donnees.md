# Dictionnaire des données — Campus Activités

## 1. Table COMPTE

Cette table permet d'identifier les utilisateurs du portail, qu'ils soient participants ou organisateurs.

| Donnée | Type proposé | Description | Contraintes |
|---|---|---|---|
| id_compte | INT | Identifiant du compte | Clé primaire, auto-incrémentée |
| nom | VARCHAR(100) | Nom de l'utilisateur | Obligatoire |
| prenom | VARCHAR(100) | Prénom de l'utilisateur | Obligatoire |
| email | VARCHAR(255) | Adresse électronique | Obligatoire, unique |
| mot_de_passe_hash | VARCHAR(255) | Empreinte du mot de passe | Obligatoire |

## 2. Table CATEGORIE

Cette table permet de classer les activités du campus.

| Donnée | Type proposé | Description | Contraintes |
|---|---|---|---|
| id_categorie | INT | Identifiant de la catégorie |* Clé primaire, auto-incrémentée |
  | libelle | VARCHAR(100) | Nom de la catégorie | Obligatoire, unique |

## 3. Table ACTIVITE

Cette table contient les informations des activités proposées sur le campus.

| Donnée | Type proposé | Description | Contraintes |
|---|---|---|---|
| id | INT UNSIGNED | Identifiant de l'activité | Clé primaire, auto-incrémentée |
| titre | VARCHAR(120) | Nom de l'activité | Obligatoire |
| description | TEXT | Présentation de l'activité | Obligatoire |
| date_activite | DATETIME | Date et heure de l'activité | Obligatoire |
| lieu | VARCHAR(120) | Lieu de l'activité | Obligatoire |
| capacite | INT UNSIGNED | Nombre maximal de participants | Obligatoire, strictement positif |
| etat | VARCHAR(20) | État de l'activité | Obligatoire : ouverte ou annulée |
| id_categorie | INT UNSIGNED | Catégorie de l'activité | Clé étrangère vers CATEGORIE |
| id_organisateur | INT UNSIGNED | Compte ayant créé l'activité | Clé étrangère vers COMPTE |

## 4. Table INSCRIPTION

Cette table associe les comptes aux activités auxquelles ils participent.

| Donnée | Type proposé | Description | Contraintes |
|---|---|---|---|
| id_compte | INT UNSIGNED | Identifiant du participant | Clé étrangère vers COMPTE |
| id_activite | INT UNSIGNED | Identifiant de l'activité | Clé étrangère vers ACTIVITE |
| date_inscription | DATETIME | Date de réalisation de l'inscription | Obligatoire, valeur par défaut : date actuelle |

La combinaison id_compte et id_activite doit être unique afin d'empêcher un même compte de s'inscrire plusieurs fois à la même activité.

## 5. Règles de gestion

- Une adresse électronique ne peut être utilisée que par un seul compte.
- Une activité appartient à une seule catégorie.
- Une activité est créée par un seul compte.
- Un compte peut créer plusieurs activités.
- Un compte peut s'inscrire à plusieurs activités.
- Une activité peut recevoir plusieurs inscriptions.
- Le nombre d'inscriptions ne doit pas dépasser la capacité de l'activité.
- Un compte ne peut pas avoir deux inscriptions pour la même activité.
- Une activité peut être ouverte ou annulée.



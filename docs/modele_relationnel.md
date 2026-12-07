# Modèle relationnel — Campus Activités

## COMPTE
- **id_compte** : INT AUTO_INCREMENT — clé primaire
- nom : VARCHAR(100) — NOT NULL
- prenom : VARCHAR(100) — NOT NULL
- email : VARCHAR(255) — NOT NULL
- mot_de_passe_hash : VARCHAR(255) —  NOT NULL
## CATEGORIE
- **id_categorie** : INT UNSIGNED — clé primaire
- libelle : VARCHAR(100) — obligatoire, unique

## ACTIVITE
- **id** : INT UNSIGNED — clé primaire
- titre : VARCHAR(120) —NOT NULL
- description : TEXT — NOT NULL
- date_activite : DATE — NOT NULL
- lieu : VARCHAR(120) — NOT NULL
- capacite : INT NOT NULL
- etat : VARCHAR(20) — NOT NULL
- id_categorie : INT NOT NULL — clé étrangère vers CATEGORIE(id_categorie)
- id_organisateur : INT NOT NULL — clé étrangère vers COMPTE(id_compte)

## INSCRIPTION
- **id_compte** : INT AUTO_INCREMENT — clé étrangère vers COMPTE(id_compte)
- **id_activite** : INT AUTO_INCREMENT — clé étrangère vers ACTIVITE(id)
- date_inscription : DATE NOT NULL 
- Clé primaire composée de: (id_compte, id_activite)

## Contraintes d'intégrité
- L'adresse e-mail d'un compte doit être unique.
- Le libellé d'une catégorie doit être unique.
- Chaque activité est liée à une seule catégorie.
- Chaque activité est créée par un seul compte.
- Un compte ne peut s'inscrire qu'une seule fois à une même activité.
- La capacité d'une activité doit être strictement positive.
- Les clés étrangères garantissent la cohérence des relations entre les tables.
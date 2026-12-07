# MCD — Campus Activités

## Entités et propriétés

### COMPTE
- id_compte (identifiant)
- nom
- prenom
- email
- mot_de_passe_hash

### CATEGORIE
- id_categorie (identifiant)
- libelle

### ACTIVITE
- id (identifiant)
- titre
- description
- date_activite
- lieu
- capacite
- etat

## Associations et cardinalités

### CLASSER
- CATEGORIE (0,N) — ACTIVITE (1,1)
- Une catégorie peut classer zéro à plusieurs activités.
- Chaque activité appartient à une et une seule catégorie.

### ORGANISER
- COMPTE (0,N) — ACTIVITE (1,1)
- Un compte peut créer zéro à plusieurs activités.
- Chaque activité est créée par un seul compte organisateur.

### PARTICIPER
- COMPTE (0,N) — ACTIVITE (0,N)
- Un compte peut s'inscrire à zéro ou plusieurs activités.
- Une activité peut recevoir zéro à plusieurs inscriptions, dans la limite de sa capacité.
- L'association PARTICIPER porte l'attribut date_inscription, elle devient la table associative INSCRIPTION dans le modèle relationnel.

## Règles de gestion
- L'adresse électronique d'un compte est unique.
- Un même compte ne peut avoir qu'une inscription à une activité donnée.
- La capacité limite le nombre d'inscriptions à une activité.
- L'état d'une activité permet notamment de distinguer une activité ouverte d'une activité annulée.

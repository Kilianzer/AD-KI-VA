# MCD — Campus Activités

## Entités

### COMPTE
- id_compte
- nom
- prenom
- email
- mot_de_passe_hash

### CATEGORIE
- id_categorie
- libelle

### ACTIVITE
- id
- titre
- description
- date_activite
- lieu
- capacite
- etat

### INSCRIPTION
- date_inscription

## Associations et cardinalités

### Classer
- CATEGORIE (0,N)
- ACTIVITE (1,1)

Une catégorie peut classer plusieurs activités. Chaque activité appartient à une seule catégorie.

### Organiser
- COMPTE (0,N)
- ACTIVITE (1,1)

Un compte peut créer plusieurs activités. Chaque activité est créée par un seul compte.

### Participer
- COMPTE (0,N)
- ACTIVITE (0,N)

Un compte peut s'inscrire à plusieurs activités et une activité peut recevoir plusieurs inscriptions.

L'association PARTICIPER devient une entité associative INSCRIPTION qui conserve la date_inscription.

## Règles de gestion

les relations : 
- Chaque activité appartient à une catégorie.
- Chaque activité est créée par un compte.
- Un compte peut participer à plusieurs activités.
- Une activité peut recevoir plusieurs inscriptions, dans la limite de sa capacité.
- Un même compte ne peut avoir qu'une inscription à une activité donnée.

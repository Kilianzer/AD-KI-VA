# Modèle conceptuel de données

## Entités

COMPTE
- id_compte (identifiant)
- nom
- prenom
- email
- mot_de_passe

ACTIVITE
- id (identifiant)
- titre
- description
- date_activite
- lieu
- capacite
- etat

CATEGORIE
- id_categorie (identifiant)
- libelle

## Associations

### ORGANISER

COMPTE (0,N) ---- ORGANISER ---- (1,1) ACTIVITE

Un compte peut organiser plusieurs activités.
Une activité possède un seul organisateur.

### CLASSER

CATEGORIE (0,N) ---- CLASSER ---- (1,1) ACTIVITE

Une catégorie peut contenir plusieurs activités.
Une activité appartient à une seule catégorie.

### PARTICIPER

COMPTE (0,N) ---- PARTICIPER ---- (0,N) ACTIVITE

Attribut : date_inscription

Un compte peut participer à plusieurs activités.
Une activité peut accueillir plusieurs participants.
Un compte ne peut s'inscrire qu'une seule fois à une même activité.
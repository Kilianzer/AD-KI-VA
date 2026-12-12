# Modèle relationnel

## COMPTE

COMPTE (id_compte, nom, prenom, email, mot_de_passe)

- Clé primaire : id_compte
- Clé unique : email

## CATEGORIE

CATEGORIE (id_categorie, libelle)

- Clé primaire : id_categorie
- Clé unique : libelle

## ACTIVITE

ACTIVITE (id, titre, description, date_activite, lieu, capacite, etat, id_categorie, id_organisateur)

- Clé primaire : id
- Clé étrangère : id_categorie référence CATEGORIE(id_categorie)
- Clé étrangère : id_organisateur référence COMPTE(id_compte)
- La capacité doit être supérieure à 0.
- L'état peut être ouverte ou annulée.

## INSCRIPTION

INSCRIPTION (id_compte, id_activite, date_inscription)

- Clé primaire composée : id_compte, id_activite
- Clé étrangère : id_compte référence COMPTE(id_compte)
- Clé étrangère : id_activite référence ACTIVITE(id)

La clé primaire composée empêche un membre de s'inscrire plusieurs fois à la même activité.
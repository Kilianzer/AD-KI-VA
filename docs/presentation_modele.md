# Présentation du modèle de données

Notre base de données contient quatre tables.

- Compte contient les informations des membres.
- Activite contient les informations des activités.
- Categorie permet de classer les activités.
- Inscription permet de savoir qui participe à une activité.

## Comment retrouver les participants à une activité ?

On recherche dans la table inscription les comptes associés
à l'identifiant de l'activité.
On retrouve ensuite leur nom et leur prénom dans la table compte.

## Comment empêcher une double inscription ?

La clé primaire composée de id_compte et id_activite empêche
un compte de s'inscrire deux fois à la même activité.

## Comment reconnaître un organisateur ?

Lorsqu'un membre crée une activité, son identifiant est enregistré
dans le champ id_organisateur de la table activite.
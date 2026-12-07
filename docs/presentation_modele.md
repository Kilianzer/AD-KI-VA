# Présentation du modèle de données — Campus Activités

Notre modèle comporte quatre tables : COMPTE, CATEGORIE, ACTIVITE et INSCRIPTION.

- COMPTE identifie les utilisateurs grâce à leur nom, prénom et adresse e-mail unique.
- CATEGORIE permet de classer les activités.
- ACTIVITE contient le titre, la description, la date, le lieu, la capacité et l'état de chaque activité. Chaque activité est rattachée à une catégorie et à un compte organisateur.
- INSCRIPTION relie un compte à une activité et conserve la date de l'inscription.

## Retrouver les participants d'une activité

La table INSCRIPTION contient l'identifiant du compte et celui de l'activité. Pour retrouver les participants,
on relie INSCRIPTION à COMPTE avec `id_compte`, puis on filtre les inscriptions sur l'identifiant de l'activité.

## Empêcher une double inscription

La table INSCRIPTION utilise une clé primaire composée de `id_compte` et `id_activite`.
Cette contrainte empêche un même compte de s'inscrire plusieurs fois à la même activité.

## Respecter la capacité

La capacité maximale est enregistrée dans ACTIVITE. Le nombre d'inscriptions associées à l'activité
permet de vérifier qu'il reste des places avant d'accepter une nouvelle inscription.

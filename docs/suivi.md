# Suivi du projet Campus Activités

## Membres du groupe

- Adam
- Kilian
- Valentin

## Travail réalisé

- Création de la base de données
- Connexion à la base de données avec PDO
- Affichage du catalogue des activités
- Affichage des fiches des activités
- Inscription et connexion au site
- Gestion des sessions et de la déconnexion
- Filtrage par catégorie
- Gestion des inscriptions et des désistements
- Création, modification et annulation des activités
- Affichage de la liste des participants
- Vérification des droits des utilisateurs
- Mise à jour du README

## Organisation du travail

Nous travaillons en groupe de trois sur un dépôt
GitHub commun.

Nous utilisons Git pour partager nos modifications
et suivre l'avancement du projet.

Nous effectuons des tests pour vérifier le bon
fonctionnement des différentes fonctionnalités.

## Recette

| Situation | Résultat attendu | Résultat observé | Vérifié par |
|---|---|---|---|
| Ouvrir le catalogue | Afficher les activités à venir | 3 activités affichées | Kilian |
| Modifier un titre dans la base | Le titre change sur le site | Titre modifié | Kilian |
| Activité passée | Elle ne doit pas apparaître | Activité absente | Kilian |
| Ouvrir une fiche existante | Afficher les informations | Fiche affichée | Kilian |
| Identifiant inexistant | Afficher un message | Activité introuvable | Kilian |
| Identifiant invalide | Afficher un message | Identifiant invalide | Kilian |
| Créer un compte | Le compte est enregistré | Compte créé | Kilian |
| Utiliser un email déjà existant | Inscription refusée | Email déjà utilisé | Kilian |
| Se connecter | Redirection vers le catalogue | Catalogue affiché | Kilian |
| Mauvais mot de passe | Connexion refusée | Message d'erreur affiché | Kilian |
| Se déconnecter | La session est fermée | Retour à la connexion | Kilian |
| Filtrer par catégorie | Les activités correspondantes apparaissent | Filtre fonctionnel | Adam |
| Afficher les places restantes | Le nombre de places est correct | Nombre de places correct | Adam |
| S'inscrire à une activité | Une place est occupée | Une place en moins | Adam |
| S'inscrire deux fois | Inscription refusée | Vous êtes déjà inscrit | Adam |
| S'inscrire à une activité complète | Inscription refusée | Activité complète | Adam |
| Consulter mes inscriptions | Les activités du membre apparaissent | Liste affichée | Adam |
| Se désister | Une place est libérée | Une place en plus | Adam |
| Créer une activité | Activité ajoutée au catalogue | Activité visible dans le catalogue | Kilian |
| Créer une activité avec une date passée | Création refusée | Message d'erreur affiché | Adam |
| Créer une activité avec une capacité de 0 | Création refusée | Capacité invalide | Kilian |
| Consulter mes activités | Affichage de mes activités uniquement | Seules mes activités apparaissent | Adam |
| Modifier une activité | Modifications enregistrées | Activité modifiée | Kilian |
| Modifier l'activité d'un autre compte | Accès refusé | Modification impossible | Adam |
| Réduire la capacité sous le nombre d'inscrits | Modification refusée | Message d'erreur affiché | Adam |
| Consulter les inscrits | Liste des participants affichée | Liste affichée | Kilian |
| Annuler une activité | Activité signalée comme annulée | État modifié et activité conservée | Kilian |
| S'inscrire à une activité annulée | Inscription refusée | Activité annulée | Adam |
| S'inscrire à une activité passée | Inscription refusée | À tester | |
| Consulter mes inscriptions après une annulation | Activité signalée comme annulée | À tester | |
| Se désister d'une activité annulée | Désistement refusé | À tester | |
| Créer une activité sans être connecté | Accès refusé | À tester | |
| Vérification des erreurs & ajouts des dernières modifications | En cours | Valentin |
## Bilan

Les principales fonctionnalités demandées dans le
cahier des charges ont été développées.

Les tests effectués permettent de vérifier le
fonctionnement du catalogue, des comptes,
des inscriptions et de la gestion des activités.

Il reste quelques vérifications à effectuer avant
le rendu du projet.

## Corrections après le premier rendu

À compléter après le retour du professeur.
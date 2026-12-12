Installation du projet
Cloner le dépôt GitHub.
Placer le projet dans le dossier htdocs de MAMP ou www de WAMP.
Démarrer Apache et MySQL.
Ouvrir phpMyAdmin.

Installation de la base de données
Importer les fichiers SQL dans cet ordre sur une base neuve :

sql/01_activite.sql
sql/02_evolution.sql

Le premier fichier crée la table activite et ajoute les activités fictives.

Le deuxième fichier ajoute les tables compte, categorie et inscription.

Les activités initiales sont associées à un organisateur fictif.
L'activité 2 appartient à la catégorie Informatique et l'activité 4
à la catégorie Sport. Les autres sont dans la catégorie Autre.

Configuration de la connexion
Copier le fichier config/connexion.exemple.php et renommer la copie
connexion.local.php dans le même dossier.

Modifier les paramètres selon la configuration de son ordinateur.

Le fichier connexion.local.php ne doit pas être envoyé sur GitHub.

Lancement du site
Avec MAMP :
http://localhost:8888/AD-KI-VA/public/index.php

Avec WAMP :
http://localhost/AD-KI-VA/public/index.php

Fonctionnalités
Consultation et filtrage des activités
Inscription et connexion des utilisateurs
Inscription et désistement aux activités
Consultation de ses inscriptions
Création, modification et annulation des activités
Consultation de la liste des inscrits

Documentation
Les documents de conception et les tests se trouvent dans le dossier docs.
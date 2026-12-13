Pour tester notre projet faite cela :


1 Cloner le dépôt GitHub.

2 Placer le projet dans le dossier htdocs de MAMP si vous êtes sur Mac sinon  www de WAMP.

3 Démarrer Apache et MySQL.
4 Ouvrir phpMyAdmin.

Installation de la base de données
Importer les fichiers SQL dans cet ordre sur une nouvelle base de données :

sql/01_activite.sql
sql/02_evolution.sql

Le premier fichier crée la table activite et ajoute les activités fictives.

Le deuxième fichier ajoute les tables compte, categorie et inscription.


L'activité 2 appartient à la catégorie Informatique et l'activité 4
à la catégorie Sport. 

Configuration de la connexion

Copier le fichier config/connexion.exemple.php et renommer la copie
connexion.local.php dans le même dossier

Modifier les paramètres selon la configuration de votre pc



Lancement du site
Avec MAMP :
http://localhost:8888/AD-KI-VA/public/index.php

Avec WAMP :
http://localhost/AD-KI-VA/public/index.php

Fonctionnalités de notre projet :

Consultation et filtrage des activités

Inscription et connexion des utilisateurs

Inscription et désistement aux activités

Consultation de ses inscriptions

Création, modification et annulation des activités

Consultation de la liste des inscrits

Merci à vous pour le temps accordé à notre projet.
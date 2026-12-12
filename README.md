# ## Installation de la base de données

1. Démarrer MAMP ou WAMP.
2. Ouvrir phpMyAdmin.
3. Importer le fichier sql/01_activite.sql.
4. Importer ensuite le fichier sql/02_evolution.sql.
5. Vérifier la connexion à la base dans src/bdd/bdd.php.

## Organisation de la base de données

La base campus_activites contient quatre tables :

- compte
- activite
- categorie
- inscription

Les activités existantes sont associées à un organisateur fictif
lors de l'importation du deuxième fichier SQL.

Chaque activité est également associée à une catégorie.
Par défaut, les activités sont classées dans la catégorie Autre,
sauf l'activité 2 en Informatique et l'activité 4 en Sport.

## Lancement du projet sous MAMP

Ouvrir cette adresse dans le navigateur :

http://localhost:8888/AD-KI-VA/public/index.php

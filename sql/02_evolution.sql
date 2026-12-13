USE campus_activites;

CREATE TABLE compte (
    id_compte INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE categorie (
    id_categorie INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

INSERT INTO categorie (libelle)
VALUES ('Sport'), ('Informatique'), ('Culture'), ('Autre');

INSERT INTO compte (nom, prenom, email, mot_de_passe)
VALUES ('Test', 'Paul', 'paul@example.com', '!');

ALTER TABLE activite
ADD etat VARCHAR(20) NOT NULL DEFAULT 'ouverte',
ADD id_categorie INT UNSIGNED,
ADD id_organisateur INT UNSIGNED,
ADD CONSTRAINT capacite_positive CHECK (capacite > 0),
ADD CONSTRAINT etat_valide CHECK (etat IN ('ouverte', 'annulee'));

UPDATE activite SET id_categorie = 4;
UPDATE activite SET id_categorie = 2 WHERE id = 2;
UPDATE activite SET id_categorie = 1 WHERE id = 4;
UPDATE activite SET id_organisateur = 1;

ALTER TABLE activite
MODIFY id_categorie INT UNSIGNED NOT NULL,
MODIFY id_organisateur INT UNSIGNED NOT NULL,
ADD FOREIGN KEY (id_categorie) REFERENCES categorie(id_categorie),
ADD FOREIGN KEY (id_organisateur) REFERENCES compte(id_compte);

CREATE TABLE inscription (
    id_compte INT UNSIGNED,
    id_activite INT UNSIGNED,
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_compte, id_activite),
    FOREIGN KEY (id_compte) REFERENCES compte(id_compte),
    FOREIGN KEY (id_activite) REFERENCES activite(id)
) ENGINE=InnoDB;
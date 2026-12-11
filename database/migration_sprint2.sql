PRAGMA foreign_keys = ON;

-- 0. Corriger la contrainte de rôle sur utilisateur (ajout de 'gestionnaire')
PRAGMA foreign_keys = OFF;
BEGIN;
CREATE TABLE utilisateur_new (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    nom              TEXT NOT NULL,
    email            TEXT NOT NULL UNIQUE,
    mot_de_passe     TEXT NOT NULL,
    role             TEXT NOT NULL DEFAULT 'membre' CHECK (role IN ('membre', 'gestionnaire', 'admin')),
    email_verifie_le TEXT,
    jeton            TEXT,
    jeton_type       TEXT CHECK (jeton_type IN ('verification', 'reinitialisation')),
    jeton_expire_le  TEXT,
    nb_echecs        INTEGER NOT NULL DEFAULT 0,
    bloque_jusqua    TEXT
);
INSERT INTO utilisateur_new SELECT id, nom, email, mot_de_passe, role, email_verifie_le, jeton, jeton_type, jeton_expire_le, nb_echecs, bloque_jusqua FROM utilisateur;
DROP TABLE utilisateur;
ALTER TABLE utilisateur_new RENAME TO utilisateur;
COMMIT;
PRAGMA foreign_keys = ON;

-- 1. Catégories : le texte devient une table
CREATE TABLE categorie (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

INSERT OR IGNORE INTO categorie (nom)
SELECT DISTINCT categorie FROM livre WHERE categorie IS NOT NULL AND trim(categorie) <> '';

ALTER TABLE livre ADD COLUMN categorie_id INTEGER REFERENCES categorie(id);
UPDATE livre SET categorie_id = (SELECT c.id FROM categorie c WHERE c.nom = livre.categorie);
ALTER TABLE livre DROP COLUMN categorie;

-- 2. Emprunts : recréer la table emprunt et ajouter les lignes
DROP TABLE emprunt;
CREATE TABLE emprunt (
    id                 INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id     INTEGER NOT NULL REFERENCES utilisateur(id),
    enregistre_par     INTEGER NOT NULL REFERENCES utilisateur(id),
    date_emprunt       TEXT    NOT NULL DEFAULT (datetime('now', 'localtime')),
    date_retour_prevue TEXT    NOT NULL
);

CREATE TABLE ligne_emprunt (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    emprunt_id  INTEGER NOT NULL REFERENCES emprunt(id),
    livre_id    INTEGER NOT NULL REFERENCES livre(id),
    date_retour TEXT
);

CREATE UNIQUE INDEX uq_livre_emprunte ON ligne_emprunt(livre_id) WHERE date_retour IS NULL;

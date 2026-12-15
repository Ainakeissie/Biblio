PRAGMA foreign_keys = ON;

-- 0. Ajouter le rôle 'gestionnaire' en remplaçant la colonne role par ALTER TABLE.
ALTER TABLE utilisateur RENAME COLUMN role TO role_ancien;
ALTER TABLE utilisateur ADD COLUMN role TEXT NOT NULL DEFAULT 'membre'
    CHECK (role IN ('membre', 'gestionnaire', 'admin'));
UPDATE utilisateur SET role = role_ancien;
ALTER TABLE utilisateur DROP COLUMN role_ancien;

-- 1. Catégories : la table categorie est nouvelle; livre est modifiée avec ALTER TABLE.
CREATE TABLE categorie (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

INSERT OR IGNORE INTO categorie (nom)
SELECT DISTINCT categorie FROM livre WHERE categorie IS NOT NULL AND trim(categorie) <> '';

ALTER TABLE livre ADD COLUMN categorie_id INTEGER REFERENCES categorie(id);
UPDATE livre SET categorie_id = (SELECT c.id FROM categorie c WHERE c.nom = livre.categorie);
ALTER TABLE livre DROP COLUMN categorie;

-- 2. Emprunts : transformer l'ancienne table en emprunts avec plusieurs lignes.
-- On renomme l'ancienne table avec ALTER TABLE, puis on migre ses données :
-- un emprunt historique devient un emprunt avec une seule ligne.
BEGIN;
ALTER TABLE emprunt RENAME TO emprunt_ancien;

CREATE TABLE emprunt (
    id                 INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id     INTEGER NOT NULL REFERENCES utilisateur(id),
    enregistre_par     INTEGER NOT NULL REFERENCES utilisateur(id),
    date_emprunt       TEXT    NOT NULL DEFAULT (datetime('now', 'localtime')),
    date_retour_prevue TEXT    NOT NULL
);

INSERT INTO emprunt (id, utilisateur_id, enregistre_par, date_emprunt, date_retour_prevue)
SELECT id, utilisateur_id, utilisateur_id, date_emprunt, date_retour_prevue
FROM emprunt_ancien;

CREATE TABLE ligne_emprunt (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    emprunt_id  INTEGER NOT NULL REFERENCES emprunt(id),
    livre_id    INTEGER NOT NULL REFERENCES livre(id),
    date_retour TEXT
);

INSERT INTO ligne_emprunt (id, emprunt_id, livre_id, date_retour)
SELECT id, id, livre_id, date_retour
FROM emprunt_ancien;

DROP TABLE emprunt_ancien;
CREATE UNIQUE INDEX uq_livre_emprunte ON ligne_emprunt(livre_id) WHERE date_retour IS NULL;
COMMIT;

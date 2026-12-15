PRAGMA foreign_keys = OFF;
BEGIN;

-- Recréer utilisateur pour élargir le CHECK du rôle sans perdre les comptes.
CREATE TABLE utilisateur_nouveau (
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

INSERT INTO utilisateur_nouveau (
    id, nom, email, mot_de_passe, role, email_verifie_le, jeton,
    jeton_type, jeton_expire_le, nb_echecs, bloque_jusqua
)
SELECT
    id, nom, email, mot_de_passe, role, email_verifie_le, jeton,
    jeton_type, jeton_expire_le, nb_echecs, bloque_jusqua
FROM utilisateur;

DROP TABLE utilisateur;
ALTER TABLE utilisateur_nouveau RENAME TO utilisateur;

CREATE TABLE categorie (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

INSERT OR IGNORE INTO categorie (nom)
SELECT DISTINCT trim(categorie)
FROM livre
WHERE categorie IS NOT NULL AND trim(categorie) <> '';

-- Recréer livre pour remplacer le texte libre par une relation vers categorie.
CREATE TABLE livre_nouveau (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    titre        TEXT NOT NULL,
    auteur       TEXT NOT NULL,
    categorie_id INTEGER REFERENCES categorie(id),
    isbn         TEXT UNIQUE,
    annee        INTEGER,
    description  TEXT,
    archive_le   TEXT
);

INSERT INTO livre_nouveau (id, titre, auteur, categorie_id, isbn, annee, description, archive_le)
SELECT
    l.id,
    l.titre,
    l.auteur,
    c.id,
    l.isbn,
    l.annee,
    l.description,
    l.archive_le
FROM livre l
LEFT JOIN categorie c ON c.nom = trim(l.categorie);

DROP TABLE livre;
ALTER TABLE livre_nouveau RENAME TO livre;

-- Transformer chaque ancien emprunt mono-livre en emprunt à une ligne.
CREATE TABLE emprunt_nouveau (
    id                 INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id     INTEGER NOT NULL REFERENCES utilisateur(id),
    enregistre_par     INTEGER NOT NULL REFERENCES utilisateur(id),
    date_emprunt       TEXT    NOT NULL DEFAULT (datetime('now', 'localtime')),
    date_retour_prevue TEXT    NOT NULL
);

INSERT INTO emprunt_nouveau (id, utilisateur_id, enregistre_par, date_emprunt, date_retour_prevue)
SELECT id, utilisateur_id, utilisateur_id, date_emprunt, date_retour_prevue
FROM emprunt;

CREATE TABLE ligne_emprunt (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    emprunt_id  INTEGER NOT NULL REFERENCES emprunt_nouveau(id),
    livre_id    INTEGER NOT NULL REFERENCES livre(id),
    date_retour TEXT
);

INSERT INTO ligne_emprunt (id, emprunt_id, livre_id, date_retour)
SELECT id, id, livre_id, date_retour FROM emprunt;

DROP TABLE emprunt;
ALTER TABLE emprunt_nouveau RENAME TO emprunt;
CREATE UNIQUE INDEX uq_livre_emprunte ON ligne_emprunt(livre_id) WHERE date_retour IS NULL;

COMMIT;
PRAGMA foreign_keys = ON;
PRAGMA foreign_key_check;

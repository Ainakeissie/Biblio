PRAGMA foreign_keys = ON;

CREATE TABLE utilisateur (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    nom              TEXT NOT NULL,
    email            TEXT NOT NULL UNIQUE,
    mot_de_passe     TEXT NOT NULL,
    role             TEXT NOT NULL DEFAULT 'membre' CHECK (role IN ('admin', 'membre', 'gestionnaire')),
    email_verifie_le TEXT,
    jeton            TEXT,
    jeton_type       TEXT CHECK (jeton_type IN ('verification', 'reinitialisation')),
    jeton_expire_le  TEXT,
    nb_echecs        INTEGER NOT NULL DEFAULT 0,
    bloque_jusqua    TEXT
);

CREATE TABLE categorie (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE livre (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    titre        TEXT NOT NULL,
    auteur       TEXT NOT NULL,
    categorie_id INTEGER REFERENCES categorie(id),
    isbn         TEXT UNIQUE,
    annee        INTEGER,
    description  TEXT,
    archive_le   TEXT
);

CREATE TABLE emprunt (
    id                 INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id     INTEGER NOT NULL REFERENCES utilisateur(id),
    livre_id           INTEGER NOT NULL REFERENCES livre(id),
    date_emprunt       TEXT NOT NULL,
    date_retour_prevue TEXT NOT NULL,
    date_retour        TEXT
);
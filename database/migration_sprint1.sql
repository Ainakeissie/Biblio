PRAGMA foreign_keys = ON;

-- Schéma initial du Sprint 1.
CREATE TABLE utilisateur (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    nom              TEXT NOT NULL,
    email            TEXT NOT NULL UNIQUE,
    mot_de_passe     TEXT NOT NULL,
    role             TEXT NOT NULL DEFAULT 'membre' CHECK (role IN ('admin', 'membre')),
    email_verifie_le TEXT,
    jeton            TEXT,
    jeton_type       TEXT CHECK (jeton_type IN ('verification', 'reinitialisation')),
    jeton_expire_le  TEXT,
    nb_echecs        INTEGER NOT NULL DEFAULT 0,
    bloque_jusqua    TEXT
);

CREATE TABLE livre (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    titre       TEXT NOT NULL,
    auteur      TEXT NOT NULL,
    categorie   TEXT,
    isbn        TEXT UNIQUE,
    annee       INTEGER,
    description TEXT,
    archive_le  TEXT
);

CREATE TABLE emprunt (
    id                 INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id     INTEGER NOT NULL REFERENCES utilisateur(id),
    livre_id           INTEGER NOT NULL REFERENCES livre(id),
    date_emprunt       TEXT NOT NULL,
    date_retour_prevue TEXT NOT NULL,
    date_retour        TEXT
);

CREATE TABLE audit_log (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    date_action    TEXT NOT NULL DEFAULT (datetime('now', 'localtime')),
    utilisateur_id INTEGER REFERENCES utilisateur(id),
    action         TEXT NOT NULL,
    cible          TEXT,
    details        TEXT,
    ip             TEXT
);

CREATE INDEX idx_audit_date ON audit_log (date_action);
CREATE INDEX idx_audit_action ON audit_log (action);
CREATE INDEX idx_audit_utilisateur ON audit_log (utilisateur_id);

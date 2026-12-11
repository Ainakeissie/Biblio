PRAGMA foreign_keys = ON;

CREATE TABLE utilisateur (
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

CREATE TABLE categorie (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE livre (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    titre       TEXT NOT NULL,
    auteur      TEXT NOT NULL,
    categorie_id INTEGER REFERENCES categorie(id),
    isbn        TEXT UNIQUE,
    annee       INTEGER,
    description TEXT,
    archive_le  TEXT,
    prix        INTEGER CHECK (prix IS NULL OR prix >= 0),
    stock_vente INTEGER NOT NULL DEFAULT 0 CHECK (stock_vente >= 0)
);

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

CREATE TABLE vente (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(id),
    enregistre_par INTEGER NOT NULL REFERENCES utilisateur(id),
    date_vente     TEXT NOT NULL DEFAULT (datetime('now', 'localtime')),
    statut         TEXT NOT NULL DEFAULT 'confirmee' CHECK (statut IN ('en_attente', 'confirmee', 'annulee'))
);

CREATE TABLE ligne_vente (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    vente_id      INTEGER NOT NULL REFERENCES vente(id) ON DELETE CASCADE,
    livre_id      INTEGER NOT NULL REFERENCES livre(id),
    quantite      INTEGER NOT NULL CHECK (quantite > 0),
    prix_unitaire INTEGER NOT NULL CHECK (prix_unitaire >= 0),
    UNIQUE (vente_id, livre_id)
);

CREATE INDEX idx_vente_membre ON vente (utilisateur_id);
CREATE INDEX idx_vente_date ON vente (date_vente);

CREATE TABLE historique_statut_vente (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    vente_id        INTEGER NOT NULL REFERENCES vente(id) ON DELETE CASCADE,
    ancien_statut   TEXT,
    nouveau_statut  TEXT NOT NULL,
    utilisateur_id  INTEGER NOT NULL REFERENCES utilisateur(id),
    date_changement TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
);

CREATE INDEX idx_historique_vente ON historique_statut_vente (vente_id, date_changement);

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

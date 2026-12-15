PRAGMA foreign_keys = ON;

BEGIN;

-- 1. Colonnes ajoutées à la table existante livre avec ALTER TABLE.
-- Prix en ariary, nombre entier.
ALTER TABLE livre ADD COLUMN prix INTEGER CHECK (prix IS NULL OR prix >= 0);
ALTER TABLE livre ADD COLUMN stock_vente INTEGER NOT NULL DEFAULT 0 CHECK (stock_vente >= 0);

-- 2. vente et ligne_vente sont de nouvelles tables.
CREATE TABLE vente (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(id),
    enregistre_par INTEGER NOT NULL REFERENCES utilisateur(id),
    date_vente     TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
);

CREATE TABLE ligne_vente (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    vente_id      INTEGER NOT NULL REFERENCES vente(id) ON DELETE CASCADE,
    livre_id      INTEGER NOT NULL REFERENCES livre(id),
    quantite      INTEGER NOT NULL CHECK (quantite > 0),
    prix_unitaire INTEGER NOT NULL CHECK (prix_unitaire >= 0),
    UNIQUE (vente_id, livre_id)
);

-- Accélèrent « Mes achats » et le filtre par période
CREATE INDEX idx_vente_membre ON vente (utilisateur_id);
CREATE INDEX idx_vente_date ON vente (date_vente);

COMMIT;

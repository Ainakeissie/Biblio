PRAGMA foreign_keys = ON;

-- Étape 4 : statut des ventes (commandes) + historique
ALTER TABLE vente ADD COLUMN statut TEXT NOT NULL DEFAULT 'confirmee' CHECK (statut IN ('en_attente','confirmee','annulee'));

CREATE TABLE IF NOT EXISTS historique_statut_vente (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    vente_id        INTEGER NOT NULL REFERENCES vente(id) ON DELETE CASCADE,
    ancien_statut   TEXT,
    nouveau_statut  TEXT NOT NULL,
    utilisateur_id  INTEGER NOT NULL REFERENCES utilisateur(id),
    date_changement TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
);

CREATE INDEX IF NOT EXISTS idx_historique_vente ON historique_statut_vente(vente_id, date_changement);

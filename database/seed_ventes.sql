PRAGMA foreign_keys = ON;

-- Vente 1 (Alice, 2 exemplaires du même livre) - une ligne
INSERT INTO vente (utilisateur_id, enregistre_par, date_vente)
VALUES (
    (SELECT id FROM utilisateur WHERE email = 'alice@biblio.test'),
    (SELECT id FROM utilisateur WHERE email = 'gestionnaire@biblio.test'),
    '2026-12-10 10:15:00'
);
INSERT INTO ligne_vente (vente_id, livre_id, quantite, prix_unitaire)
VALUES (
    (SELECT id FROM vente WHERE date_vente = '2026-12-10 10:15:00' AND utilisateur_id = (SELECT id FROM utilisateur WHERE email = 'alice@biblio.test')),
    (SELECT id FROM livre WHERE titre = 'Le Petit Prince'),
    2,
    (SELECT prix FROM livre WHERE titre = 'Le Petit Prince')
);
UPDATE livre SET stock_vente = stock_vente - 2 WHERE titre = 'Le Petit Prince';

-- Vente 2 (Bruno)
INSERT INTO vente (utilisateur_id, enregistre_par, date_vente)
VALUES (
    (SELECT id FROM utilisateur WHERE email = 'bruno@biblio.test'),
    (SELECT id FROM utilisateur WHERE email = 'admin@biblio.test'),
    '2026-12-11 14:30:00'
);
INSERT INTO ligne_vente (vente_id, livre_id, quantite, prix_unitaire)
VALUES (
    (SELECT id FROM vente WHERE date_vente = '2026-12-11 14:30:00' AND utilisateur_id = (SELECT id FROM utilisateur WHERE email = 'bruno@biblio.test')),
    (SELECT id FROM livre WHERE titre = '1984'),
    1,
    (SELECT prix FROM livre WHERE titre = '1984')
);
UPDATE livre SET stock_vente = stock_vente - 1 WHERE titre = '1984';

-- Vente 3 (Chloe) - 2 lignes
INSERT INTO vente (utilisateur_id, enregistre_par, date_vente)
VALUES (
    (SELECT id FROM utilisateur WHERE email = 'chloe@biblio.test'),
    (SELECT id FROM utilisateur WHERE email = 'gestionnaire@biblio.test'),
    '2026-12-12 09:45:00'
);
INSERT INTO ligne_vente (vente_id, livre_id, quantite, prix_unitaire)
VALUES (
    (SELECT id FROM vente WHERE date_vente = '2026-12-12 09:45:00' AND utilisateur_id = (SELECT id FROM utilisateur WHERE email = 'chloe@biblio.test')),
    (SELECT id FROM livre WHERE titre = 'Dune'),
    1,
    (SELECT prix FROM livre WHERE titre = 'Dune')
);
UPDATE livre SET stock_vente = stock_vente - 1 WHERE titre = 'Dune';
INSERT INTO ligne_vente (vente_id, livre_id, quantite, prix_unitaire)
VALUES (
    (SELECT id FROM vente WHERE date_vente = '2026-12-12 09:45:00' AND utilisateur_id = (SELECT id FROM utilisateur WHERE email = 'chloe@biblio.test')),
    (SELECT id FROM livre WHERE titre = 'Clean Code'),
    1,
    (SELECT prix FROM livre WHERE titre = 'Clean Code')
);
UPDATE livre SET stock_vente = stock_vente - 1 WHERE titre = 'Clean Code';

-- Vente 4 (David)
INSERT INTO vente (utilisateur_id, enregistre_par, date_vente)
VALUES (
    (SELECT id FROM utilisateur WHERE email = 'david@biblio.test'),
    (SELECT id FROM utilisateur WHERE email = 'gestionnaire@biblio.test'),
    '2026-12-13 16:20:00'
);
INSERT INTO ligne_vente (vente_id, livre_id, quantite, prix_unitaire)
VALUES (
    (SELECT id FROM vente WHERE date_vente = '2026-12-13 16:20:00' AND utilisateur_id = (SELECT id FROM utilisateur WHERE email = 'david@biblio.test')),
    (SELECT id FROM livre WHERE titre = "Sapiens : Une brève histoire de l'humanité"),
    1,
    (SELECT prix FROM livre WHERE titre = "Sapiens : Une brève histoire de l'humanité")
);
UPDATE livre SET stock_vente = stock_vente - 1 WHERE titre = "Sapiens : Une brève histoire de l'humanité";

-- Vente 5 (Emma)
INSERT INTO vente (utilisateur_id, enregistre_par, date_vente)
VALUES (
    (SELECT id FROM utilisateur WHERE email = 'emma@biblio.test'),
    (SELECT id FROM utilisateur WHERE email = 'admin@biblio.test'),
    '2026-12-14 11:00:00'
);
INSERT INTO ligne_vente (vente_id, livre_id, quantite, prix_unitaire)
VALUES (
    (SELECT id FROM vente WHERE date_vente = '2026-12-14 11:00:00' AND utilisateur_id = (SELECT id FROM utilisateur WHERE email = 'emma@biblio.test')),
    (SELECT id FROM livre WHERE titre = "Harry Potter à l'école des sorciers"),
    1,
    (SELECT prix FROM livre WHERE titre = "Harry Potter à l'école des sorciers")
);
UPDATE livre SET stock_vente = stock_vente - 1 WHERE titre = "Harry Potter à l'école des sorciers";

PRAGMA foreign_keys = ON;

-- Catégories
INSERT INTO categorie (nom) VALUES
('Roman'),
('Science-Fiction'),
('Fantastique'),
('Fantasy'),
('Policier'),
('Histoire'),
('Biographie'),
('Philosophie'),
('Informatique'),
('Science'),
('Poésie'),
('Théâtre'),
('Jeunesse'),
('Art'),
('Économie'),
('Classique'),
('Drame'),
('Bande dessinée'),
('Humour'),
('Développement personnel'),
('Stratégie'),
('Satire'),
('Astronomie'),
('Mystère');

-- Livres d'essai pour la bibliothèque
INSERT INTO livre (titre, auteur, categorie_id, isbn, annee, description, prix, stock_vente) VALUES
('Le Petit Prince', 'Antoine de Saint-Exupéry', (SELECT id FROM categorie WHERE nom = 'Roman'), '978-2-07-040850-4', 1943, 'Un conte poétique et philosophique sur l''amitié, l''amour et le sens de la vie.', 15000, 5),
('1984', 'George Orwell', (SELECT id FROM categorie WHERE nom = 'Science-Fiction'), '978-0-452-28423-4', 1949, 'Un roman dystopique sur un régime totalitaire et la surveillance de masse.', 18000, 3),
('Harry Potter à l''école des sorciers', 'J.K. Rowling', (SELECT id FROM categorie WHERE nom = 'Fantastique'), '978-2-07-054127-0', 1997, 'Un jeune sorcier découvre ses pouvoirs et entre à Poudlard.', 20000, 8),
('Le Seigneur des Anneaux', 'J.R.R. Tolkien', (SELECT id FROM categorie WHERE nom = 'Fantasy'), '978-2-07-061288-8', 1954, 'Une épopée héroïque pour détruire l''Anneau unique et sauver la Terre du Milieu.', 25000, 4),
('Da Vinci Code', 'Dan Brown', (SELECT id FROM categorie WHERE nom = 'Policier'), '978-2-7096-2493-4', 2003, 'Une enquête haletante mêlant art, religion et sociétés secrètes.', 16000, 6),
('Sapiens : Une brève histoire de l''humanité', 'Yuval Noah Harari', (SELECT id FROM categorie WHERE nom = 'Histoire'), '978-2-226-25701-7', 2011, 'Un panorama de l''histoire de l''espèce humaine, de la préhistoire à aujourd''hui.', 22000, 2),
('Steve Jobs', 'Walter Isaacson', (SELECT id FROM categorie WHERE nom = 'Biographie'), '978-2-7096-3699-9', 2011, 'La biographie autorisée du cofondateur d''Apple.', 24000, 1),
('L''Étranger', 'Albert Camus', (SELECT id FROM categorie WHERE nom = 'Philosophie'), '978-2-07-036002-4', 1942, 'Un roman sur l’absurdité de la condition humaine.', 12000, 0),
('Clean Code', 'Robert C. Martin', (SELECT id FROM categorie WHERE nom = 'Informatique'), '978-0-13-235088-4', 2008, 'Un guide des bonnes pratiques pour écrire du code lisible et maintenable.', 35000, 7),
('Une brève histoire du temps', 'Stephen Hawking', (SELECT id FROM categorie WHERE nom = 'Science'), '978-2-08-081238-4', 1988, 'Une exploration accessible des grands mystères de l''univers.', 19000, 3),
('Les Misérables', 'Victor Hugo', (SELECT id FROM categorie WHERE nom = 'Classique'), '978-2-253-09633-0', 1862, 'La fresque sociale et humaine de Jean Valjean dans la France du XIXe siècle.', 17000, 0),
('Dune', 'Frank Herbert', (SELECT id FROM categorie WHERE nom = 'Science-Fiction'), '978-2-266-15556-4', 1965, 'Une saga de science-fiction sur la planète désertique Arrakis.', 21000, 5),
('Le Nom de la rose', 'Umberto Eco', (SELECT id FROM categorie WHERE nom = 'Mystère'), '978-2-253-03313-7', 1980, 'Une enquête médiévale dans une abbaye italienne.', 17000, 4),
('L''Alchimiste', 'Paulo Coelho', (SELECT id FROM categorie WHERE nom = 'Roman'), '978-2-290-00354-0', 1988, 'Le voyage initiatique d''un jeune berger andalou.', 14000, 0),
('Fondation', 'Isaac Asimov', (SELECT id FROM categorie WHERE nom = 'Science-Fiction'), '978-2-07-046361-9', 1951, 'Un empire galactique au bord de l’effondrement et la science de la psychohistoire.', NULL, 0),
('Le Hobbit', 'J.R.R. Tolkien', (SELECT id FROM categorie WHERE nom = 'Fantasy'), '978-2-253-04936-7', 1937, 'Bilbo part à l’aventure avec des nains pour reprendre un trésor.', NULL, 0),
('Orgueil et Préjugés', 'Jane Austen', (SELECT id FROM categorie WHERE nom = 'Classique'), '978-2-253-06714-9', 1813, 'Une histoire d’amour et de classes sociales dans l’Angleterre du XIXe siècle.', NULL, 0),
('La Peste', 'Albert Camus', (SELECT id FROM categorie WHERE nom = 'Philosophie'), '978-2-07-036042-0', 1947, 'Un roman allégorique sur la solidarité humaine face à l’absurdité.', NULL, 0),
('Astérix le Gaulois', 'René Goscinny', (SELECT id FROM categorie WHERE nom = 'Bande dessinée'), '978-2-01-210001-2', 1961, 'Les aventures d''Astérix et Obélix face à l''occupation romaine.', NULL, 0),
('L''Art de la guerre', 'Sun Tzu', (SELECT id FROM categorie WHERE nom = 'Stratégie'), '978-2-08-071059-8', -500, 'Un traité classique sur la stratégie militaire et la prise de décision.', NULL, 0),
('Le Rouge et le Noir', 'Stendhal', (SELECT id FROM categorie WHERE nom = 'Classique'), '978-2-253-00456-4', 1830, 'Le parcours ambitieux de Julien Sorel dans la société française.', NULL, 0),
('Cyrano de Bergerac', 'Edmond Rostand', (SELECT id FROM categorie WHERE nom = 'Théâtre'), '978-2-253-09854-9', 1897, 'Un héros au grand cœur et au grand nez, maître de l’escrime et des mots.', NULL, 0),
('Les Fleurs du mal', 'Charles Baudelaire', (SELECT id FROM categorie WHERE nom = 'Poésie'), '978-2-253-09629-3', 1857, 'Un recueil majeur de la poésie française.', NULL, 0),
('Le Petit Nicolas', 'René Goscinny', (SELECT id FROM categorie WHERE nom = 'Jeunesse'), '978-2-07-061276-5', 1959, 'Les histoires drôles d’un écolier et de ses copains.', NULL, 0),
('Histoire de l''art', 'E.H. Gombrich', (SELECT id FROM categorie WHERE nom = 'Art'), '978-0-7148-9207-8', 1950, 'Une introduction claire à l''histoire de l''art.', NULL, 0),
('Le Capital au XXIe siècle', 'Thomas Piketty', (SELECT id FROM categorie WHERE nom = 'Économie'), '978-2-02-108228-9', 2013, 'Une analyse des inégalités et du capital.', NULL, 0),
('Hamlet', 'William Shakespeare', (SELECT id FROM categorie WHERE nom = 'Théâtre'), '978-2-07-046570-5', 1603, 'Le prince du Danemark face à la vengeance et au doute.', NULL, 0),
('Germinal', 'Émile Zola', (SELECT id FROM categorie WHERE nom = 'Drame'), '978-2-253-00403-0', 1885, 'La vie dure des mineurs dans le nord de la France.', NULL, 0),
('Le Guide du voyageur galactique', 'Douglas Adams', (SELECT id FROM categorie WHERE nom = 'Humour'), '978-2-07-043743-6', 1979, 'Une comédie de science-fiction absurde à travers la galaxie.', NULL, 0),
('Cosmos', 'Carl Sagan', (SELECT id FROM categorie WHERE nom = 'Astronomie'), '978-2-07-042190-9', 1980, 'Un voyage fascinant à travers l''univers et la place de l''humanité.', NULL, 0);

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

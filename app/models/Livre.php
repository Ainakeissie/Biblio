<?php

class Livre
{
    public int $id;
    public string $titre;
    public string $auteur;
    public ?string $categorie = null;
    public ?int $categorie_id = null;
    public ?string $isbn;
    public ?int $annee;
    public ?string $description;
    public ?string $archive_le;
    public $prix = null;
    public $stock_vente = 0;

    private static function resoudreCategorieId(PDO $db, $nom): ?int
    {
        $nom = trim((string) ($nom ?? ''));
        if ($nom === '') {
            return null;
        }
        $stmt = $db->prepare('SELECT id FROM categorie WHERE nom = :nom');
        $stmt->execute([':nom' => $nom]);
        $id = $stmt->fetchColumn();
        if ($id !== false) {
            return (int) $id;
        }
        $stmt = $db->prepare('INSERT INTO categorie (nom) VALUES (:nom)');
        $stmt->execute([':nom' => $nom]);
        return (int) $db->lastInsertId();
    }

    public static function lister(PDO $db, array $filtres, string $tri = 'titre', string $sens = 'asc', int $page = 1, int $parPage = 10): array
    {
        $colonnesTri = [
            'titre' => 'l.titre',
            'auteur' => 'l.auteur',
            'categorie' => 'c.nom',
            'annee' => 'l.annee',
        ];
        if (!isset($colonnesTri[$tri])) {
            $tri = 'titre';
        }
        $ordre = $colonnesTri[$tri];
        $sens = strtolower($sens) === 'desc' ? 'DESC' : 'ASC';

        $where = 'WHERE l.archive_le IS NULL';
        $params = [];
        if (!empty($filtres['recherche'])) {
            $where .= ' AND (l.titre LIKE :recherche OR l.auteur LIKE :recherche)';
            $params[':recherche'] = '%' . $filtres['recherche'] . '%';
        }
        if (!empty($filtres['categorie'])) {
            $where .= ' AND c.nom = :categorie';
            $params[':categorie'] = $filtres['categorie'];
        }

        $page = max(1, $page);
        $parPage = max(1, $parPage);
        $offset = ($page - 1) * $parPage;

        $sql = "SELECT l.*, c.nom AS categorie
                FROM livre l
                LEFT JOIN categorie c ON c.id = l.categorie_id
                $where
                ORDER BY $ordre $sens
                LIMIT :limit OFFSET :offset";
        $stmt = $db->prepare($sql);
        foreach ($params as $nom => $valeur) {
            $stmt->bindValue($nom, $valeur, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $parPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    public static function compter(PDO $db, array $filtres): int
    {
        $where = 'WHERE l.archive_le IS NULL';
        $params = [];
        if (!empty($filtres['recherche'])) {
            $where .= ' AND (l.titre LIKE :recherche OR l.auteur LIKE :recherche)';
            $params[':recherche'] = '%' . $filtres['recherche'] . '%';
        }
        if (!empty($filtres['categorie'])) {
            $where .= ' AND c.nom = :categorie';
            $params[':categorie'] = $filtres['categorie'];
        }
        $sql = "SELECT COUNT(*)
                FROM livre l
                LEFT JOIN categorie c ON c.id = l.categorie_id
                $where";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public static function trouver(PDO $db, int $id, bool $avecArchives = false)
    {
        $sql = "SELECT l.*, c.nom AS categorie
                FROM livre l
                LEFT JOIN categorie c ON c.id = l.categorie_id
                WHERE l.id = :id";
        if (!$avecArchives) {
            $sql .= ' AND l.archive_le IS NULL';
        }
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $livre = $stmt->fetchObject(self::class);
        if ($livre === false) {
            return null;
        }
        return $livre;
    }

    public static function creer(PDO $db, array $donnees)
    {
        $categorieId = self::resoudreCategorieId($db, $donnees['categorie'] ?? null);
        $sql = 'INSERT INTO livre (titre, auteur, categorie_id, isbn, annee, description) VALUES (:titre, :auteur, :categorie_id, :isbn, :annee, :description)';
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':titre' => $donnees['titre'],
            ':auteur' => $donnees['auteur'],
            ':categorie_id' => $categorieId,
            ':isbn' => $donnees['isbn'] ?? null,
            ':annee' => $donnees['annee'] ?? null,
            ':description' => $donnees['description'] ?? null,
        ]);
        return (int) $db->lastInsertId();
    }

    public static function modifier(PDO $db, int $id, array $donnees)
    {
        $categorieId = self::resoudreCategorieId($db, $donnees['categorie'] ?? null);
        $sql = 'UPDATE livre SET titre = :titre, auteur = :auteur, categorie_id = :categorie_id, isbn = :isbn, annee = :annee, description = :description WHERE id = :id';
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':titre' => $donnees['titre'],
            ':auteur' => $donnees['auteur'],
            ':categorie_id' => $categorieId,
            ':isbn' => $donnees['isbn'] ?? null,
            ':annee' => $donnees['annee'] ?? null,
            ':description' => $donnees['description'] ?? null,
            ':id' => $id,
        ]);
    }

    public static function archiver(PDO $db, int $id)
    {
        $sql = "UPDATE livre SET archive_le = datetime('now') WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    public static function restaurer(PDO $db, int $id)
    {
        $sql = 'UPDATE livre SET archive_le = NULL WHERE id = :id';
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    public static function categories(PDO $db)
    {
        $sql = "SELECT nom FROM categorie ORDER BY nom";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function isbnExiste($db, $isbn, $saufId = null)
    {
        $sql = 'SELECT COUNT(*) FROM livre WHERE isbn = :isbn';
        $params = [':isbn' => $isbn];
        if ($saufId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $saufId;
        }
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    public static function listerArchives($db)
    {
        $sql = "SELECT l.*, c.nom AS categorie
                FROM livre l
                LEFT JOIN categorie c ON c.id = l.categorie_id
                WHERE l.archive_le IS NOT NULL
                ORDER BY l.archive_le DESC";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    public static function supprimerDefinitivement(PDO $db, int $id): void
    {
        $sql = 'DELETE FROM livre WHERE id = :id AND archive_le IS NOT NULL';
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);
    }
}

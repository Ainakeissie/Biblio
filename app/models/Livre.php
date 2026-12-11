<?php

class Livre
{
    public int $id;
    public string $titre;
    public string $auteur;
    public ?string $categorie;
    public ?string $isbn;
    public ?int $annee;
    public ?string $description;
    public ?string $archive_le;

    public static function lister(PDO $db, array $filtres, string $tri = 'titre', string $sens = 'asc', int $page = 1, int $parPage = 10): array
    {
        $colonnes = ['titre', 'auteur', 'categorie', 'annee'];
        if (!in_array($tri, $colonnes, true)) {
            $tri = 'titre';
        }
        $sens = strtolower($sens) === 'desc' ? 'DESC' : 'ASC';
        $where = 'WHERE archive_le IS NULL';
        $params = [];
        if (!empty($filtres['recherche'])) {
            $where .= ' AND (titre LIKE :recherche OR auteur LIKE :recherche)';
            $params[':recherche'] = '%' . $filtres['recherche'] . '%';
        }
        if (!empty($filtres['categorie'])) {
            $where .= ' AND categorie = :categorie';
            $params[':categorie'] = $filtres['categorie'];
        }
        $page = max(1, $page);
        $parPage = max(1, $parPage);
        $offset = ($page - 1) * $parPage;
        $sql = "SELECT * FROM livre $where ORDER BY $tri $sens LIMIT :limit OFFSET :offset";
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
        $where = 'WHERE archive_le IS NULL';
        $params = [];
        if (!empty($filtres['recherche'])) {
            $where .= ' AND (titre LIKE :recherche OR auteur LIKE :recherche)';
            $params[':recherche'] = '%' . $filtres['recherche'] . '%';
        }
        if (!empty($filtres['categorie'])) {
            $where .= ' AND categorie = :categorie';
            $params[':categorie'] = $filtres['categorie'];
        }
        $sql = "SELECT COUNT(*) FROM livre $where";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public static function trouver(PDO $db, int $id, bool $avecArchives = false)
    {
        $sql = 'SELECT * FROM livre WHERE id = :id';
        if (!$avecArchives) {
            $sql .= ' AND archive_le IS NULL';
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
        $sql = 'INSERT INTO livre (titre, auteur, categorie, isbn, annee, description) VALUES (:titre, :auteur, :categorie, :isbn, :annee, :description)';
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':titre' => $donnees['titre'],
            ':auteur' => $donnees['auteur'],
            ':categorie' => $donnees['categorie'] ?? null,
            ':isbn' => $donnees['isbn'] ?? null,
            ':annee' => $donnees['annee'] ?? null,
            ':description' => $donnees['description'] ?? null,
        ]);
        return (int) $db->lastInsertId();
    }

    public static function modifier(PDO $db, int $id, array $donnees)
    {
        $sql = 'UPDATE livre SET titre = :titre, auteur = :auteur, categorie = :categorie, isbn = :isbn, annee = :annee, description = :description WHERE id = :id';
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':titre' => $donnees['titre'],
            ':auteur' => $donnees['auteur'],
            ':categorie' => $donnees['categorie'] ?? null,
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
        $sql = "SELECT DISTINCT categorie FROM livre WHERE archive_le IS NULL AND categorie IS NOT NULL AND categorie <> '' ORDER BY categorie";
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
        $sql = 'SELECT * FROM livre WHERE archive_le IS NOT NULL ORDER BY archive_le DESC';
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

<?php

class Livre
{
    public int $id;
    public string $titre;
    public string $auteur;
    public ?int $categorie_id;
    public ?string $categorie_nom;
    public ?string $isbn;
    public ?int $annee;
    public ?string $description;
    public ?string $archive_le;
    public int $emprunte = 0;

    public static function lister(PDO $db, array $filtres, string $tri = 'titre', string $sens = 'asc', int $page = 1, int $parPage = 10): array
    {
        $colonnes = [
            'titre' => 'l.titre',
            'auteur' => 'l.auteur',
            'categorie' => 'c.nom',
            'categorie_nom' => 'c.nom',
            'annee' => 'l.annee',
        ];
        $tri = $colonnes[$tri] ?? 'l.titre';
        $sens = strtolower($sens) === 'desc' ? 'DESC' : 'ASC';
        $where = 'WHERE l.archive_le IS NULL';
        $params = [];
        if (!empty($filtres['recherche'])) {
            $where .= ' AND (l.titre LIKE :recherche OR l.auteur LIKE :recherche)';
            $params[':recherche'] = '%' . $filtres['recherche'] . '%';
        }
        $categorieId = $filtres['categorie_id'] ?? $filtres['categorie'] ?? null;
        if ($categorieId !== null && $categorieId !== '') {
            $where .= ' AND l.categorie_id = :categorie_id';
            $params[':categorie_id'] = (int) $categorieId;
        }

        $page = max(1, $page);
        $parPage = max(1, $parPage);
        $offset = ($page - 1) * $parPage;
        $sql = "SELECT l.*, c.nom AS categorie_nom,
                       EXISTS (SELECT 1 FROM ligne_emprunt le WHERE le.livre_id = l.id AND le.date_retour IS NULL) AS emprunte
                FROM livre l
                LEFT JOIN categorie c ON c.id = l.categorie_id
                $where
                ORDER BY $tri $sens
                LIMIT :limit OFFSET :offset";
        $stmt = $db->prepare($sql);
        foreach ($params as $nom => $valeur) {
            $type = $nom === ':categorie_id' ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue($nom, $valeur, $type);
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
        $categorieId = $filtres['categorie_id'] ?? $filtres['categorie'] ?? null;
        if ($categorieId !== null && $categorieId !== '') {
            $where .= ' AND l.categorie_id = :categorie_id';
            $params[':categorie_id'] = (int) $categorieId;
        }
        $sql = "SELECT COUNT(*) FROM livre l $where";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public static function trouver(PDO $db, int $id, bool $avecArchives = false)
    {
        $sql = "SELECT l.*, c.nom AS categorie_nom,
                       EXISTS (SELECT 1 FROM ligne_emprunt le WHERE le.livre_id = l.id AND le.date_retour IS NULL) AS emprunte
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
        $sql = 'INSERT INTO livre (titre, auteur, categorie_id, isbn, annee, description) VALUES (:titre, :auteur, :categorie_id, :isbn, :annee, :description)';
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':titre' => $donnees['titre'],
            ':auteur' => $donnees['auteur'],
            ':categorie_id' => $donnees['categorie_id'] ?? null,
            ':isbn' => $donnees['isbn'] ?? null,
            ':annee' => $donnees['annee'] ?? null,
            ':description' => $donnees['description'] ?? null,
        ]);
        return (int) $db->lastInsertId();
    }

    public static function modifier(PDO $db, int $id, array $donnees)
    {
        $sql = 'UPDATE livre SET titre = :titre, auteur = :auteur, categorie_id = :categorie_id, isbn = :isbn, annee = :annee, description = :description WHERE id = :id';
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':titre' => $donnees['titre'],
            ':auteur' => $donnees['auteur'],
            ':categorie_id' => $donnees['categorie_id'] ?? null,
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
        $sql = 'SELECT id, nom FROM categorie ORDER BY nom';
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        $sql = 'SELECT l.*, c.nom AS categorie_nom
                FROM livre l
                LEFT JOIN categorie c ON c.id = l.categorie_id
                WHERE l.archive_le IS NOT NULL
                ORDER BY l.archive_le DESC';
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    public static function supprimerDefinitivement(PDO $db, int $id): void
    {
        $sql = 'DELETE FROM livre WHERE id = :id AND archive_le IS NOT NULL';
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    public static function compterDisponibles(PDO $db): int
    {
        $sql = "SELECT COUNT(*)
                FROM livre l
                WHERE l.archive_le IS NULL
                  AND NOT EXISTS (
                      SELECT 1 FROM ligne_emprunt le
                      WHERE le.livre_id = l.id AND le.date_retour IS NULL
                  )";
        $stmt = $db->query($sql);
        return (int) $stmt->fetchColumn();
    }

    public static function compterEmpruntes(PDO $db): int
    {
        $sql = "SELECT COUNT(DISTINCT le.livre_id)
                FROM ligne_emprunt le
                JOIN livre l ON l.id = le.livre_id
                WHERE le.date_retour IS NULL
                  AND l.archive_le IS NULL";
        $stmt = $db->query($sql);
        return (int) $stmt->fetchColumn();
    }
}

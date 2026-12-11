<?php

class Emprunt
{
    public int $id;
    public int $utilisateur_id;
    public int $enregistre_par;
    public string $date_emprunt;
    public string $date_retour_prevue;
    public ?string $nom_membre = null;
    public ?string $statut = null;

    private static function statutSql(): string
    {
        return "CASE
            WHEN EXISTS (SELECT 1 FROM ligne_emprunt le2 WHERE le2.emprunt_id = e.id AND le2.date_retour IS NULL) = 0 THEN 'termine'
            WHEN e.date_retour_prevue < datetime('now', 'localtime') THEN 'en_retard'
            ELSE 'en_cours'
        END";
    }

    public static function creer(PDO $db, int $utilisateurId, int $enregistrePar, array $livreIds, string $dateRetourPrevue): int
    {
        try {
            $db->beginTransaction();

            $sql = 'INSERT INTO emprunt (utilisateur_id, enregistre_par, date_retour_prevue) VALUES (:utilisateur_id, :enregistre_par, :date_retour_prevue)';
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':utilisateur_id' => $utilisateurId,
                ':enregistre_par' => $enregistrePar,
                ':date_retour_prevue' => $dateRetourPrevue,
            ]);

            $empruntId = (int) $db->lastInsertId();

            $sqlLigne = 'INSERT INTO ligne_emprunt (emprunt_id, livre_id) VALUES (:emprunt_id, :livre_id)';
            $stmtLigne = $db->prepare($sqlLigne);
            foreach ($livreIds as $livreId) {
                $stmtLigne->execute([
                    ':emprunt_id' => $empruntId,
                    ':livre_id' => (int) $livreId,
                ]);
            }

            $db->commit();
            return $empruntId;
        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw new RuntimeException('Un livre n est plus disponible');
        }
    }

    public static function trouver(PDO $db, int $id): ?Emprunt
    {
        $statut = self::statutSql();
        $sql = "SELECT e.*, u.nom AS nom_membre, $statut AS statut
                FROM emprunt e
                JOIN utilisateur u ON u.id = e.utilisateur_id
                WHERE e.id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $emprunt = $stmt->fetch();
        if ($emprunt === false) {
            return null;
        }
        return $emprunt;
    }

    public static function lignes(PDO $db, int $empruntId): array
    {
        $sql = 'SELECT le.id, le.emprunt_id, le.livre_id, le.date_retour, l.titre, l.auteur
                FROM ligne_emprunt le
                JOIN livre l ON l.id = le.livre_id
                WHERE le.emprunt_id = :emprunt_id
                ORDER BY l.titre ASC';
        $stmt = $db->prepare($sql);
        $stmt->execute([':emprunt_id' => $empruntId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function ligneAppartient(PDO $db, int $ligneId, int $empruntId): bool
    {
        $sql = 'SELECT 1 FROM ligne_emprunt WHERE id = :id AND emprunt_id = :emprunt_id';
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $ligneId, ':emprunt_id' => $empruntId]);
        return $stmt->fetchColumn() !== false;
    }

    public static function retourner(PDO $db, int $ligneId): void
    {
        $sql = "UPDATE ligne_emprunt SET date_retour = :date_retour WHERE id = :id AND date_retour IS NULL";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':date_retour' => date('Y-m-d H:i:s'),
            ':id' => $ligneId,
        ]);
    }

    public static function livresDisponibles(PDO $db, string $recherche = ''): array
    {
        $sql = "SELECT l.*
                FROM livre l
                WHERE l.archive_le IS NULL
                  AND NOT EXISTS (
                      SELECT 1 FROM ligne_emprunt le
                      WHERE le.livre_id = l.id AND le.date_retour IS NULL
                  )";
        $params = [];
        if (trim($recherche) !== '') {
            $sql .= ' AND (l.titre LIKE :recherche OR l.auteur LIKE :recherche)';
            $params[':recherche'] = '%' . $recherche . '%';
        }
        $sql .= ' ORDER BY l.titre ASC';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function livreEstEmprunte(PDO $db, int $livreId): bool
    {
        $sql = 'SELECT 1 FROM ligne_emprunt WHERE livre_id = :livre_id AND date_retour IS NULL LIMIT 1';
        $stmt = $db->prepare($sql);
        $stmt->execute([':livre_id' => $livreId]);
        return $stmt->fetchColumn() !== false;
    }

    public static function historiqueLivre(PDO $db, int $livreId): array
    {
        $statut = self::statutSql();
        $sql = "SELECT e.id AS emprunt_id, e.utilisateur_id, u.nom AS nom_membre,
                       e.date_emprunt, e.date_retour_prevue, le.date_retour, $statut AS statut
                FROM ligne_emprunt le
                JOIN emprunt e ON e.id = le.emprunt_id
                JOIN utilisateur u ON u.id = e.utilisateur_id
                WHERE le.livre_id = :livre_id
                ORDER BY e.date_emprunt DESC, e.id DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute([':livre_id' => $livreId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function lister(PDO $db, array $filtres = []): array
    {
        $statut = self::statutSql();
        $where = [];
        $params = [];
        if (!empty($filtres['membre_id'])) {
            $where[] = 'e.utilisateur_id = :membre_id';
            $params[':membre_id'] = (int) $filtres['membre_id'];
        }
        $sql = "SELECT e.*, u.nom AS nom_membre, $statut AS statut
                FROM emprunt e
                JOIN utilisateur u ON u.id = e.utilisateur_id";
        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        if (!empty($filtres['statut'])) {
            $sql .= (empty($where) ? ' WHERE ' : ' AND ') . "($statut) = :statut";
            $params[':statut'] = $filtres['statut'];
        }
        $sql .= ' ORDER BY e.date_emprunt DESC, e.id DESC';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    public static function compter(PDO $db, array $filtres = []): int
    {
        $statut = self::statutSql();
        $where = [];
        $params = [];
        if (!empty($filtres['membre_id'])) {
            $where[] = 'e.utilisateur_id = :membre_id';
            $params[':membre_id'] = (int) $filtres['membre_id'];
        }
        $sql = "SELECT COUNT(*)
                FROM emprunt e
                JOIN utilisateur u ON u.id = e.utilisateur_id";
        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        if (!empty($filtres['statut'])) {
            $sql .= (empty($where) ? ' WHERE ' : ' AND ') . "($statut) = :statut";
            $params[':statut'] = $filtres['statut'];
        }
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
}

<?php

class Emprunt
{
    public static function livreEstEmprunte(PDO $db, int $livreId): bool
    {
        $stmt = $db->prepare('SELECT 1 FROM emprunt WHERE livre_id = :livre_id AND date_retour IS NULL LIMIT 1');
        $stmt->execute([':livre_id' => $livreId]);
        return $stmt->fetchColumn() !== false;
    }

    public static function historiqueLivre(PDO $db, int $livreId): array
    {
        $sql = "SELECT e.id AS emprunt_id, e.utilisateur_id, u.nom AS nom_membre,
                       e.date_emprunt, e.date_retour_prevue, e.date_retour,
                       CASE
                           WHEN e.date_retour IS NOT NULL THEN 'termine'
                           WHEN e.date_retour_prevue < datetime('now', 'localtime') THEN 'en_retard'
                           ELSE 'en_cours'
                       END AS statut
                FROM emprunt e
                JOIN utilisateur u ON u.id = e.utilisateur_id
                WHERE e.livre_id = :livre_id
                ORDER BY e.date_emprunt DESC, e.id DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute([':livre_id' => $livreId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

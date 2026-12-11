<?php

class Categorie
{
    public int $id;
    public string $nom;
    public int $nb_livres = 0;

    // Liste les catégories et leurs livres actifs.
    public static function lister(PDO $db): array
    {
        $sql = 'SELECT c.id, c.nom, COUNT(l.id) AS nb_livres
                FROM categorie c
                LEFT JOIN livre l
                    ON l.categorie_id = c.id AND l.archive_le IS NULL
                GROUP BY c.id, c.nom
                ORDER BY c.nom';
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    // Vérifie le nom sans tenir compte de la casse.
    public static function nomExiste(PDO $db, string $nom): bool
    {
        $sql = 'SELECT COUNT(*) FROM categorie WHERE LOWER(nom) = LOWER(:nom)';
        $stmt = $db->prepare($sql);
        $stmt->execute([':nom' => $nom]);
        return (int) $stmt->fetchColumn() > 0;
    }

    // Crée une catégorie et retourne son id.
    public static function creer(PDO $db, string $nom): int
    {
        $sql = 'INSERT INTO categorie (nom) VALUES (:nom)';
        $stmt = $db->prepare($sql);
        $stmt->execute([':nom' => $nom]);
        return (int) $db->lastInsertId();
    }
}

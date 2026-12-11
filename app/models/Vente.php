<?php

class Vente
{
    public int $id;
    public int $utilisateur_id;        // le membre qui achète
    public int $enregistre_par;        // le gestionnaire ou l'admin qui a saisi
    public string $date_vente;
    // Remplis seulement par trouver() et lister() :
    public ?string $membre_nom = null;
    public ?int $nb_articles = null;   // somme des quantités
    public ?int $total = null;         // somme de quantite * prix_unitaire, en ariary

    /**
     * @param array<int, array{livre_id:mixed, quantite:mixed}> $lignes
     */
    public static function creer(PDO $db, int $membreId, int $enregistrePar, array $lignes): int
    {
        // Regrouper les lignes du même livre en additionnant les quantités
        $regroupees = [];
        foreach ($lignes as $ligne) {
            $livreId = $ligne['livre_id'] ?? null;
            $quantite = $ligne['quantite'] ?? null;

            if (!is_int($livreId) && !(is_string($livreId) && ctype_digit($livreId))) {
                throw new RuntimeException('Livre non vendable');
            }
            $livreId = (int) $livreId;
            if ($livreId <= 0) {
                throw new RuntimeException('Livre non vendable');
            }

            if (!is_int($quantite) && !(is_string($quantite) && ctype_digit($quantite))) {
                throw new RuntimeException('Stock insuffisant');
            }
            $quantite = (int) $quantite;
            if ($quantite < 1) {
                throw new RuntimeException('Stock insuffisant');
            }

            if (!isset($regroupees[$livreId])) {
                $regroupees[$livreId] = 0;
            }
            $regroupees[$livreId] += $quantite;
        }

        if (empty($regroupees)) {
            throw new RuntimeException('Stock insuffisant');
        }

        try {
            $db->beginTransaction();

            $stmtVente = $db->prepare(
                'INSERT INTO vente (utilisateur_id, enregistre_par) VALUES (?, ?)'
            );
            $stmtVente->execute([$membreId, $enregistrePar]);
            $venteId = (int) $db->lastInsertId();

            $stmtPrix = $db->prepare(
                'SELECT prix FROM livre WHERE id = ? AND archive_le IS NULL AND prix IS NOT NULL'
            );
            $stmtStock = $db->prepare(
                'UPDATE livre SET stock_vente = stock_vente - ? WHERE id = ? AND stock_vente >= ?'
            );
            $stmtLigne = $db->prepare(
                'INSERT INTO ligne_vente (vente_id, livre_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)'
            );

            foreach ($regroupees as $livreId => $quantite) {
                $stmtPrix->execute([$livreId]);
                $prix = $stmtPrix->fetchColumn();
                if ($prix === false) {
                    $db->rollBack();
                    throw new RuntimeException('Livre non vendable');
                }
                $prix = (int) $prix;

                $stmtStock->execute([$quantite, $livreId, $quantite]);
                if ($stmtStock->rowCount() === 0) {
                    $db->rollBack();
                    throw new RuntimeException('Stock insuffisant');
                }

                $stmtLigne->execute([$venteId, $livreId, $quantite, $prix]);
            }

            $db->commit();
            return $venteId;
        } catch (RuntimeException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw new RuntimeException('Stock insuffisant');
        }
    }

    public static function trouver(PDO $db, int $id): ?Vente
    {
        $sql = "SELECT v.*,
                       u.nom AS membre_nom,
                       COALESCE(SUM(lv.quantite), 0) AS nb_articles,
                       COALESCE(SUM(lv.quantite * lv.prix_unitaire), 0) AS total
                FROM vente v
                JOIN utilisateur u ON u.id = v.utilisateur_id
                LEFT JOIN ligne_vente lv ON lv.vente_id = v.id
                WHERE v.id = ?
                GROUP BY v.id";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $vente = $stmt->fetch();
        if ($vente === false) {
            return null;
        }
        $vente->nb_articles = (int) $vente->nb_articles;
        $vente->total = (int) $vente->total;
        return $vente;
    }

    public static function lignes(PDO $db, int $venteId): array
    {
        $sql = "SELECT lv.livre_id, l.titre, l.auteur, lv.quantite, lv.prix_unitaire,
                       (lv.quantite * lv.prix_unitaire) AS sous_total
                FROM ligne_vente lv
                JOIN livre l ON l.id = lv.livre_id
                WHERE lv.vente_id = ?
                ORDER BY l.titre ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute([$venteId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @param array{recherche?:string,membre_id?:mixed,du?:string,au?:string} $filtres
     * @return array{0:string,1:array<int,mixed>}
     */
    private static function construireFiltres(array $filtres): array
    {
        $conditions = [];
        $valeurs = [];

        $recherche = trim((string) ($filtres['recherche'] ?? ''));
        if ($recherche !== '') {
            $conditions[] = '(u.nom LIKE ? OR u.email LIKE ?)';
            $like = '%' . $recherche . '%';
            $valeurs[] = $like;
            $valeurs[] = $like;
        }

        $membreId = $filtres['membre_id'] ?? null;
        if ($membreId !== null && $membreId !== '') {
            $conditions[] = 'v.utilisateur_id = ?';
            $valeurs[] = (int) $membreId;
        }

        $du = trim((string) ($filtres['du'] ?? ''));
        if ($du !== '') {
            $conditions[] = 'v.date_vente >= ?';
            $valeurs[] = $du . ' 00:00:00';
        }

        $au = trim((string) ($filtres['au'] ?? ''));
        if ($au !== '') {
            $conditions[] = 'v.date_vente <= ?';
            $valeurs[] = $au . ' 23:59:59';
        }

        $where = '';
        if (!empty($conditions)) {
            $where = 'WHERE ' . implode(' AND ', $conditions);
        }

        return [$where, $valeurs];
    }

    /**
     * @param array{recherche?:string,membre_id?:mixed,du?:string,au?:string} $filtres
     * @return Vente[]
     */
    public static function lister(PDO $db, array $filtres, string $tri = 'date_vente', string $sens = 'desc', int $page = 1, int $parPage = 10): array
    {
        $colonnesTri = [
            'id' => 'v.id',
            'date_vente' => 'v.date_vente',
            'membre_nom' => 'u.nom',
            'total' => 'total',
        ];
        if (!isset($colonnesTri[$tri])) {
            $tri = 'date_vente';
        }
        $ordre = $colonnesTri[$tri];
        $sens = strtolower($sens) === 'asc' ? 'ASC' : 'DESC';

        $page = max(1, $page);
        $parPage = max(1, $parPage);
        $offset = ($page - 1) * $parPage;

        [$where, $valeurs] = self::construireFiltres($filtres);

        $sql = "SELECT v.*,
                       u.nom AS membre_nom,
                       COALESCE(SUM(lv.quantite), 0) AS nb_articles,
                       COALESCE(SUM(lv.quantite * lv.prix_unitaire), 0) AS total
                FROM vente v
                JOIN utilisateur u ON u.id = v.utilisateur_id
                LEFT JOIN ligne_vente lv ON lv.vente_id = v.id
                $where
                GROUP BY v.id
                ORDER BY $ordre $sens, v.id DESC
                LIMIT ? OFFSET ?";
        $stmt = $db->prepare($sql);
        $position = 1;
        foreach ($valeurs as $valeur) {
            $stmt->bindValue($position, $valeur, is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR);
            $position++;
        }
        $stmt->bindValue($position, $parPage, PDO::PARAM_INT);
        $stmt->bindValue($position + 1, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    /**
     * @param array{recherche?:string,membre_id?:mixed,du?:string,au?:string} $filtres
     */
    public static function compter(PDO $db, array $filtres): int
    {
        [$where, $valeurs] = self::construireFiltres($filtres);
        $sql = "SELECT COUNT(DISTINCT v.id)
                FROM vente v
                JOIN utilisateur u ON u.id = v.utilisateur_id
                LEFT JOIN ligne_vente lv ON lv.vente_id = v.id
                $where";
        $stmt = $db->prepare($sql);
        $stmt->execute($valeurs);
        return (int) $stmt->fetchColumn();
    }

    /**
     * @param array{recherche?:string,membre_id?:mixed,du?:string,au?:string} $filtres
     */
    public static function totalSelection(PDO $db, array $filtres): int
    {
        [$where, $valeurs] = self::construireFiltres($filtres);
        $sql = "SELECT COALESCE(SUM(lv.quantite * lv.prix_unitaire), 0)
                FROM vente v
                JOIN utilisateur u ON u.id = v.utilisateur_id
                LEFT JOIN ligne_vente lv ON lv.vente_id = v.id
                $where";
        $stmt = $db->prepare($sql);
        $stmt->execute($valeurs);
        return (int) $stmt->fetchColumn();
    }

    public static function livresAVendre(PDO $db, string $recherche = ''): array
    {
        $sql = "SELECT id, titre, auteur, prix, stock_vente
                FROM livre
                WHERE archive_le IS NULL
                  AND prix IS NOT NULL
                  AND stock_vente > 0";
        $params = [];
        $recherche = trim($recherche);
        if ($recherche !== '') {
            $sql .= ' AND (titre LIKE ? OR auteur LIKE ?)';
            $like = '%' . $recherche . '%';
            $params[] = $like;
            $params[] = $like;
        }
        $sql .= ' ORDER BY titre ASC';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array{nb_ventes:int, nb_articles:int, chiffre_affaires:int}
     */
    public static function totauxPeriode(PDO $db, string $du, string $au): array
    {
        $sql = "SELECT COUNT(DISTINCT v.id) AS nb_ventes,
                       COALESCE(SUM(lv.quantite), 0) AS nb_articles,
                       COALESCE(SUM(lv.quantite * lv.prix_unitaire), 0) AS chiffre_affaires
                FROM vente v
                LEFT JOIN ligne_vente lv ON lv.vente_id = v.id
                WHERE v.date_vente >= ? AND v.date_vente <= ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$du . ' 00:00:00', $au . ' 23:59:59']);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row === false) {
            return ['nb_ventes' => 0, 'nb_articles' => 0, 'chiffre_affaires' => 0];
        }
        return [
            'nb_ventes' => (int) ($row['nb_ventes'] ?? 0),
            'nb_articles' => (int) ($row['nb_articles'] ?? 0),
            'chiffre_affaires' => (int) ($row['chiffre_affaires'] ?? 0),
        ];
    }
}

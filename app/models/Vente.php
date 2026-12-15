<?php

class Vente
{
    public const STATUT_EN_ATTENTE = 'en_attente';
    public const STATUT_CONFIRMEE = 'confirmee';
    public const STATUT_ANNULEE = 'annulee';

    public const TRANSITIONS = [
        self::STATUT_EN_ATTENTE => [self::STATUT_CONFIRMEE, self::STATUT_ANNULEE],
        self::STATUT_CONFIRMEE => [self::STATUT_ANNULEE],
        self::STATUT_ANNULEE => [],
    ];

    public $id;
    public $utilisateur_id;
    public $enregistre_par;
    public $date_vente;
    public $statut;
    public $membre_nom;
    public $nb_lignes;
    public $total;

    public static function construireFiltres($filtre, $dateDebut, $dateFin)
    {
        $conditions = [];
        $parametres = [];

        if ($filtre === 'jour') {
            $conditions[] = "date(v.date_vente) = date('now', 'localtime')";
        } elseif ($filtre === 'semaine') {
            $conditions[] = "date(v.date_vente) >= date('now', 'localtime', '-6 days')";
        } elseif ($filtre === 'mois') {
            $conditions[] = "strftime('%Y-%m', v.date_vente) = strftime('%Y-%m', 'now', 'localtime')";
        } elseif ($filtre === 'periode') {
            if (!empty($dateDebut)) {
                $conditions[] = 'date(v.date_vente) >= :date_debut';
                $parametres[':date_debut'] = $dateDebut;
            }
            if (!empty($dateFin)) {
                $conditions[] = 'date(v.date_vente) <= :date_fin';
                $parametres[':date_fin'] = $dateFin;
            }
        }

        $where = '';
        if (!empty($conditions)) {
            $where = ' WHERE ' . implode(' AND ', $conditions);
        }

        return [$where, $parametres];
    }

    private static function baseSelect()
    {
        return "SELECT v.*, u.nom AS membre_nom,
                       COUNT(lv.id) AS nb_lignes,
                       COALESCE(SUM(lv.quantite * lv.prix_unitaire), 0) AS total
                FROM vente v
                JOIN utilisateur u ON u.id = v.utilisateur_id
                LEFT JOIN ligne_vente lv ON lv.vente_id = v.id";
    }

    public static function lister($db, $where, $params, $limit, $offset)
    {
        $sql = self::baseSelect() . $where . ' GROUP BY v.id ORDER BY v.date_vente DESC, v.id DESC LIMIT :limit OFFSET :offset';
        $stmt = $db->prepare($sql);
        foreach ($params as $nom => $valeur) {
            $stmt->bindValue($nom, $valeur);
        }
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public static function compter($db, $where, $params)
    {
        $sql = "SELECT COUNT(*) FROM (SELECT v.id FROM vente v $where GROUP BY v.id)";
        $stmt = $db->prepare($sql);
        foreach ($params as $nom => $valeur) {
            $stmt->bindValue($nom, $valeur);
        }
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public static function totalSelection($db, $where, $params)
    {
        $sql = "SELECT COALESCE(SUM(lv.quantite * lv.prix_unitaire), 0)
                FROM vente v
                JOIN ligne_vente lv ON lv.vente_id = v.id
                $where";
        $stmt = $db->prepare($sql);
        foreach ($params as $nom => $valeur) {
            $stmt->bindValue($nom, $valeur);
        }
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public static function trouver($db, $id)
    {
        $sql = self::baseSelect() . ' WHERE v.id = :id GROUP BY v.id';
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => (int) $id]);
        $vente = $stmt->fetch(PDO::FETCH_OBJ);
        return $vente ?: null;
    }

    public static function lignes($db, $venteId)
    {
        $sql = "SELECT lv.*, l.titre, l.auteur, l.isbn,
                       (lv.quantite * lv.prix_unitaire) AS sous_total
                FROM ligne_vente lv
                JOIN livre l ON l.id = lv.livre_id
                WHERE lv.vente_id = :vente_id
                ORDER BY l.titre ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute([':vente_id' => (int) $venteId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function livresAVendre($db)
    {
        $sql = "SELECT id, titre, auteur, prix, stock_vente
                FROM livre
                WHERE archive_le IS NULL AND prix IS NOT NULL AND stock_vente > 0
                ORDER BY titre ASC";
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    private static function entierPositif($valeur): ?int
    {
        if (!is_int($valeur) && !is_string($valeur)) {
            return null;
        }

        $entier = filter_var($valeur, FILTER_VALIDATE_INT);
        return $entier !== false && $entier > 0 ? $entier : null;
    }

    /**
     * Valide les données d'une création de vente ou d'un changement de statut.
     * Les erreurs sont indexées par champ pour être réutilisées par les pages
     * HTML et par l'API.
     */
    public static function valider(PDO $db, array $data, bool $creation = false, ?string $statutActuel = null): array
    {
        $erreurs = [];

        if ($creation) {
            $utilisateurId = self::entierPositif($data['utilisateur_id'] ?? null);
            if ($utilisateurId === null) {
                $erreurs['utilisateur_id'] = 'entier positif attendu';
            } else {
                $stmt = $db->prepare("SELECT 1 FROM utilisateur WHERE id = :id AND role = 'membre'");
                $stmt->execute([':id' => $utilisateurId]);
                if (!$stmt->fetchColumn()) {
                    $erreurs['utilisateur_id'] = 'membre introuvable';
                }
            }

            $lignes = $data['lignes'] ?? null;
            if (!is_array($lignes) || $lignes === []) {
                $erreurs['lignes'] = 'au moins une ligne de vente est obligatoire';
            } else {
                $idsVus = [];
                $erreursLignes = [];
                $stmtLivre = $db->prepare('SELECT titre, prix, stock_vente FROM livre WHERE id = :id AND archive_le IS NULL');

                foreach ($lignes as $index => $ligne) {
                    $numero = (int) $index + 1;
                    if (!is_array($ligne)) {
                        $erreursLignes[] = 'ligne ' . $numero . ' : objet attendu';
                        continue;
                    }

                    $livreId = self::entierPositif($ligne['livre_id'] ?? null);
                    $quantite = self::entierPositif($ligne['quantite'] ?? null);
                    if ($livreId === null) {
                        $erreursLignes[] = 'ligne ' . $numero . ' : livre_id doit être un entier positif';
                        continue;
                    }
                    if ($quantite === null) {
                        $erreursLignes[] = 'ligne ' . $numero . ' : quantite doit être un entier positif';
                        continue;
                    }
                    if (isset($idsVus[$livreId])) {
                        $erreursLignes[] = 'ligne ' . $numero . ' : un même livre ne peut apparaître qu’une fois';
                        continue;
                    }
                    $idsVus[$livreId] = true;

                    $stmtLivre->execute([':id' => $livreId]);
                    $livre = $stmtLivre->fetch(PDO::FETCH_ASSOC);
                    if (!$livre || $livre['prix'] === null) {
                        $erreursLignes[] = 'ligne ' . $numero . ' : livre introuvable ou non disponible à la vente';
                        continue;
                    }
                    if ($quantite > (int) $livre['stock_vente']) {
                        $erreursLignes[] = 'ligne ' . $numero . ' : stock insuffisant pour « ' . $livre['titre'] . ' » (stock : ' . (int) $livre['stock_vente'] . ')';
                    }
                }

                if ($erreursLignes !== []) {
                    $erreurs['lignes'] = implode('; ', $erreursLignes);
                }
            }

            $statut = array_key_exists('statut', $data) ? $data['statut'] : self::STATUT_CONFIRMEE;
            if (!is_string($statut) || !in_array($statut, [self::STATUT_EN_ATTENTE, self::STATUT_CONFIRMEE], true)) {
                $erreurs['statut'] = 'statut initial invalide';
            }

            return $erreurs;
        }

        $nouveauStatut = $data['statut'] ?? null;
        if (!is_string($nouveauStatut) || $nouveauStatut === '') {
            $erreurs['statut'] = 'obligatoire';
        } elseif (!in_array($nouveauStatut, [self::STATUT_EN_ATTENTE, self::STATUT_CONFIRMEE, self::STATUT_ANNULEE], true)) {
            $erreurs['statut'] = 'valeur inconnue';
        } elseif ($statutActuel === null) {
            $erreurs['statut'] = 'statut actuel introuvable';
        } elseif ($nouveauStatut !== $statutActuel && !in_array($nouveauStatut, self::TRANSITIONS[$statutActuel] ?? [], true)) {
            $erreurs['statut'] = 'transition de statut non autorisée';
        }

        return $erreurs;
    }

    public static function creer($db, $utilisateurId, $enregistrePar, $lignes, $statut = self::STATUT_CONFIRMEE)
    {
        $db->beginTransaction();
        try {
            $stmt = $db->prepare('INSERT INTO vente (utilisateur_id, enregistre_par, date_vente, statut) VALUES (:utilisateur_id, :enregistre_par, datetime(\'now\', \'localtime\'), :statut)');
            $stmt->execute([
                ':utilisateur_id' => (int) $utilisateurId,
                ':enregistre_par' => (int) $enregistrePar,
                ':statut' => $statut,
            ]);
            $venteId = (int) $db->lastInsertId();

            $stmtLivre = $db->prepare('SELECT id, prix, stock_vente FROM livre WHERE id = :id AND archive_le IS NULL');
            $stmtInsert = $db->prepare('INSERT INTO ligne_vente (vente_id, livre_id, quantite, prix_unitaire) VALUES (:vente_id, :livre_id, :quantite, :prix_unitaire)');
            $stmtStock = $db->prepare('UPDATE livre SET stock_vente = stock_vente - :quantite WHERE id = :id');

            foreach ($lignes as $ligne) {
                $livreId = (int) ($ligne['livre_id'] ?? 0);
                $quantite = (int) ($ligne['quantite'] ?? 0);

                $stmtLivre->execute([':id' => $livreId]);
                $livre = $stmtLivre->fetch(PDO::FETCH_ASSOC);
                if (!$livre) {
                    throw new RuntimeException('Livre introuvable pour la vente.');
                }
                if ($livre['prix'] === null) {
                    throw new RuntimeException('Ce livre n\'est pas à vendre.');
                }
                if ($quantite < 1 || $quantite > (int) $livre['stock_vente']) {
                    throw new RuntimeException('Quantité invalide ou stock insuffisant.');
                }

                $stmtInsert->execute([
                    ':vente_id' => $venteId,
                    ':livre_id' => $livreId,
                    ':quantite' => $quantite,
                    ':prix_unitaire' => (int) $livre['prix'],
                ]);
                $stmtStock->execute([
                    ':quantite' => $quantite,
                    ':id' => $livreId,
                ]);
            }

            // Historique initial (création)
            $stmtHist = $db->prepare('INSERT INTO historique_statut_vente (vente_id, ancien_statut, nouveau_statut, utilisateur_id, date_changement) VALUES (:vente_id, NULL, :nouveau_statut, :utilisateur_id, datetime(\'now\', \'localtime\'))');
            $stmtHist->execute([
                ':vente_id' => $venteId,
                ':nouveau_statut' => $statut,
                ':utilisateur_id' => (int) $enregistrePar,
            ]);

            $db->commit();
            return $venteId;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public static function changerStatut($db, $venteId, $nouveauStatut, $utilisateurId)
    {
        $db->beginTransaction();
        try {
            $stmt = $db->prepare('SELECT id, statut FROM vente WHERE id = :id');
            $stmt->execute([':id' => (int) $venteId]);
            $vente = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$vente) {
                throw new RuntimeException('Vente introuvable.');
            }

            $ancienStatut = $vente['statut'] ?? self::STATUT_CONFIRMEE;
            $autorises = self::TRANSITIONS[$ancienStatut] ?? [];
            if (!in_array($nouveauStatut, $autorises, true)) {
                throw new RuntimeException('Transition de statut non autorisée.');
            }

            // Si annulation, restituer le stock
            if ($nouveauStatut === self::STATUT_ANNULEE) {
                $stmtLignes = $db->prepare('SELECT livre_id, quantite FROM ligne_vente WHERE vente_id = :vente_id');
                $stmtLignes->execute([':vente_id' => (int) $venteId]);
                $lignes = $stmtLignes->fetchAll(PDO::FETCH_ASSOC);
                $stmtStock = $db->prepare('UPDATE livre SET stock_vente = stock_vente + :quantite WHERE id = :id');
                foreach ($lignes as $ligne) {
                    $stmtStock->execute([
                        ':quantite' => (int) $ligne['quantite'],
                        ':id' => (int) $ligne['livre_id'],
                    ]);
                }
            }

            $stmtMaj = $db->prepare('UPDATE vente SET statut = :statut WHERE id = :id');
            $stmtMaj->execute([
                ':statut' => $nouveauStatut,
                ':id' => (int) $venteId,
            ]);

            $stmtHist = $db->prepare('INSERT INTO historique_statut_vente (vente_id, ancien_statut, nouveau_statut, utilisateur_id, date_changement) VALUES (:vente_id, :ancien_statut, :nouveau_statut, :utilisateur_id, datetime(\'now\', \'localtime\'))');
            $stmtHist->execute([
                ':vente_id' => (int) $venteId,
                ':ancien_statut' => $ancienStatut,
                ':nouveau_statut' => $nouveauStatut,
                ':utilisateur_id' => (int) $utilisateurId,
            ]);

            $db->commit();
            return true;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public static function historique($db, $venteId)
    {
        $sql = "SELECT h.*, u.nom AS utilisateur_nom
                FROM historique_statut_vente h
                JOIN utilisateur u ON u.id = h.utilisateur_id
                WHERE h.vente_id = :vente_id
                ORDER BY h.date_changement ASC, h.id ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute([':vente_id' => (int) $venteId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function statutsPossibles($statutActuel)
    {
        return self::TRANSITIONS[$statutActuel] ?? [];
    }
}

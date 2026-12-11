<?php

class AuditLog
{
    public static function enregistrer($db, $action, $details = null, $cible = null, $utilisateurId = null)
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $sql = 'INSERT INTO audit_log (date_action, utilisateur_id, action, cible, details, ip)
                VALUES (datetime(\'now\', \'localtime\'), :utilisateur_id, :action, :cible, :details, :ip)';
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':utilisateur_id' => $utilisateurId !== null ? (int) $utilisateurId : null,
            ':action' => $action,
            ':cible' => $cible,
            ':details' => $details,
            ':ip' => $ip,
        ]);
        return (int) $db->lastInsertId();
    }

    public static function lister($db, $filtres, $page, $parPage)
    {
        [$where, $params] = self::construireFiltres($filtres);
        $offset = ($page - 1) * $parPage;

        $sql = "SELECT a.*, u.nom AS utilisateur_nom, u.email AS utilisateur_email
                FROM audit_log a
                LEFT JOIN utilisateur u ON u.id = a.utilisateur_id
                $where
                ORDER BY a.date_action DESC, a.id DESC
                LIMIT :limit OFFSET :offset";
        $stmt = $db->prepare($sql);
        foreach ($params as $nom => $valeur) {
            $stmt->bindValue($nom, $valeur);
        }
        $stmt->bindValue(':limit', (int) $parPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function compter($db, $filtres)
    {
        [$where, $params] = self::construireFiltres($filtres);
        $sql = "SELECT COUNT(*) FROM audit_log a $where";
        $stmt = $db->prepare($sql);
        foreach ($params as $nom => $valeur) {
            $stmt->bindValue($nom, $valeur);
        }
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public static function actions($db)
    {
        $sql = "SELECT DISTINCT action FROM audit_log ORDER BY action ASC";
        return $db->query($sql)->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function utilisateurs($db)
    {
        $sql = "SELECT DISTINCT u.id, u.nom, u.email
                FROM audit_log a
                JOIN utilisateur u ON u.id = a.utilisateur_id
                ORDER BY u.nom ASC";
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    private static function construireFiltres($filtres)
    {
        $conditions = [];
        $params = [];

        $action = trim((string) ($filtres['action'] ?? ''));
        if ($action !== '') {
            $conditions[] = 'a.action = :action';
            $params[':action'] = $action;
        }

        $utilisateurId = (int) ($filtres['utilisateur_id'] ?? 0);
        if ($utilisateurId > 0) {
            $conditions[] = 'a.utilisateur_id = :utilisateur_id';
            $params[':utilisateur_id'] = $utilisateurId;
        }

        $dateDebut = trim((string) ($filtres['date_debut'] ?? ''));
        if ($dateDebut !== '') {
            $conditions[] = 'date(a.date_action) >= :date_debut';
            $params[':date_debut'] = $dateDebut;
        }

        $dateFin = trim((string) ($filtres['date_fin'] ?? ''));
        if ($dateFin !== '') {
            $conditions[] = 'date(a.date_action) <= :date_fin';
            $params[':date_fin'] = $dateFin;
        }

        $where = '';
        if (!empty($conditions)) {
            $where = ' WHERE ' . implode(' AND ', $conditions);
        }

        return [$where, $params];
    }
}

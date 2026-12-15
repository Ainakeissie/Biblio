<?php

class Utilisateur
{
    public $id;
    public $nom;
    public $email;
    public $mot_de_passe;
    public $role;
    public $email_verifie_le;
    public $jeton;
    public $jeton_type;
    public $jeton_expire_le;
    public $nb_echecs;
    public $bloque_jusqua;

    public static function trouver($db, $id)
    {
        $sql = 'SELECT * FROM utilisateur WHERE id = :id';
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $user = $stmt->fetch();
        if ($user === false) {
            return null;
        }
        return $user;
    }

    public static function trouverParEmail($db, $email)
    {
        $sql = 'SELECT * FROM utilisateur WHERE email = :email';
        $stmt = $db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $user = $stmt->fetch();
        if ($user === false) {
            return null;
        }
        return $user;
    }

    public static function creer($db, $nom, $email, $motDePasse)
    {
        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
        $sql = 'INSERT INTO utilisateur (nom, email, mot_de_passe, role) VALUES (:nom, :email, :mot_de_passe, :role)';
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':email' => $email,
            ':mot_de_passe' => $hash,
            ':role' => 'membre',
        ]);
        return (int) $db->lastInsertId();
    }

    public static function enregistrerEchec($db, $id)
    {
        $sql = 'UPDATE utilisateur SET nb_echecs = nb_echecs + 1 WHERE id = :id';
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);

        $sql2 = 'SELECT nb_echecs FROM utilisateur WHERE id = :id';
        $stmt2 = $db->prepare($sql2);
        $stmt2->execute([':id' => $id]);
        $nb = (int) $stmt2->fetchColumn();
        if ($nb >= 5) {
            $sql3 = "UPDATE utilisateur SET bloque_jusqua = datetime('now', '+15 minutes') WHERE id = :id";
            $stmt3 = $db->prepare($sql3);
            $stmt3->execute([':id' => $id]);
        }
    }

    public static function reinitialiserEchecs($db, $id)
    {
        $sql = 'UPDATE utilisateur SET nb_echecs = 0, bloque_jusqua = NULL WHERE id = :id';
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    public function estBloque()
    {
        if (empty($this->bloque_jusqua)) {
            return false;
        }
        return strtotime($this->bloque_jusqua) > time();
    }

    public static function creerJeton($db, $id, $type, $dureeMinutes)
    {
        $jeton = bin2hex(random_bytes(16));
        $expire = date('Y-m-d H:i:s', time() + ($dureeMinutes * 60));
        $sql = 'UPDATE utilisateur SET jeton = :jeton, jeton_type = :type, jeton_expire_le = :expire WHERE id = :id';
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':jeton' => $jeton,
            ':type' => $type,
            ':expire' => $expire,
            ':id' => $id,
        ]);
        return $jeton;
    }

    public static function trouverParJeton($db, $jeton, $type)
    {
        $sql = 'SELECT * FROM utilisateur WHERE jeton = :jeton AND jeton_type = :type';
        $stmt = $db->prepare($sql);
        $stmt->execute([':jeton' => $jeton, ':type' => $type]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $user = $stmt->fetch();
        if ($user === false) {
            return null;
        }
        if (empty($user->jeton_expire_le) || strtotime($user->jeton_expire_le) < time()) {
            return null;
        }
        return $user;
    }

    public static function marquerEmailVerifie($db, $id)
    {
        $sql = "UPDATE utilisateur SET email_verifie_le = datetime('now'), jeton = NULL, jeton_type = NULL, jeton_expire_le = NULL WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    public static function changerMotDePasse($db, $id, $nouveau)
    {
        $hash = password_hash($nouveau, PASSWORD_DEFAULT);
        $sql = 'UPDATE utilisateur SET mot_de_passe = :mot_de_passe, jeton = NULL, jeton_type = NULL, jeton_expire_le = NULL WHERE id = :id';
        $stmt = $db->prepare($sql);
        $stmt->execute([':mot_de_passe' => $hash, ':id' => $id]);
    }

    public static function modifierProfil($db, $id, $nom, $email)
    {
        $sql = 'UPDATE utilisateur SET nom = :nom, email = :email WHERE id = :id';
        $stmt = $db->prepare($sql);
        $stmt->execute([':nom' => $nom, ':email' => $email, ':id' => $id]);
    }

    public static function listerMembres(PDO $db): array
    {
        $sql = "SELECT id, nom, email FROM utilisateur WHERE role = 'membre' ORDER BY nom ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouverMembre(PDO $db, int $id): ?array
    {
        $sql = "SELECT id, nom, email, email_verifie_le
                FROM utilisateur
                WHERE id = :id AND role = 'membre'";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $membre = $stmt->fetch(PDO::FETCH_ASSOC);
        return $membre === false ? null : $membre;
    }

    public static function listerAvecEmprunts(PDO $db, string $recherche = ''): array
    {
        $sql = "SELECT u.id, u.nom, u.email,
            SUM(CASE WHEN EXISTS (SELECT 1 FROM ligne_emprunt le WHERE le.emprunt_id = e.id AND le.date_retour IS NULL) THEN 1 ELSE 0 END) AS nb_en_cours,
            COUNT(e.id) AS nb_total
            FROM utilisateur u
            LEFT JOIN emprunt e ON e.utilisateur_id = u.id
            WHERE u.role = 'membre'";
        $params = [];
        if (trim($recherche) !== '') {
            $sql .= ' AND (u.nom LIKE :recherche OR u.email LIKE :recherche)';
            $params[':recherche'] = '%' . $recherche . '%';
        }
        $sql .= ' GROUP BY u.id, u.nom, u.email ORDER BY u.nom ASC';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function lister(PDO $db, string $recherche = ''): array
    {
        $sql = "SELECT id, nom, email, role, email_verifie_le FROM utilisateur";
        $params = [];
        if (trim($recherche) !== '') {
            $sql .= " WHERE (nom LIKE :recherche OR email LIKE :recherche)";
            $params[':recherche'] = '%' . $recherche . '%';
        }
        $sql .= " ORDER BY nom ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function changerRole(PDO $db, int $id, string $role): void
    {
        $sql = 'UPDATE utilisateur SET role = :role WHERE id = :id';
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':role' => $role,
            ':id' => $id,
        ]);
    }

    public static function compterAdmins(PDO $db): int
    {
        $sql = "SELECT COUNT(*) FROM utilisateur WHERE role = 'admin'";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public static function compter(PDO $db): int
    {
        $stmt = $db->query('SELECT COUNT(*) FROM utilisateur');
        return (int) $stmt->fetchColumn();
    }

    public static function compterMembres(PDO $db): int
    {
        $stmt = $db->query("SELECT COUNT(*) FROM utilisateur WHERE role = 'membre'");
        return (int) $stmt->fetchColumn();
    }

    public static function effacerVerification(PDO $db, int $id): void
    {
        $stmt = $db->prepare('UPDATE utilisateur SET email_verifie_le = NULL WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }
}

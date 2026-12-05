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
}

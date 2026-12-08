<?php

$db = new PDO('sqlite:' . __DIR__ . '/database.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');

$comptes = [
    ['nom' => 'Gestionnaire', 'email' => 'gestionnaire@biblio.test', 'mot_de_passe' => 'gestionnaire123', 'role' => 'gestionnaire'],
    ['nom' => 'Admin', 'email' => 'admin@biblio.test', 'mot_de_passe' => 'admin123', 'role' => 'admin'],
];

foreach ($comptes as $compte) {
    $verif = $db->prepare('SELECT id FROM utilisateur WHERE email = :email');
    $verif->execute([':email' => $compte['email']]);
    if ($verif->fetch()) {
        echo $compte['email'] . " existe deja\n";
        continue;
    }

    $hash = password_hash($compte['mot_de_passe'], PASSWORD_DEFAULT);
    $sql = 'INSERT INTO utilisateur (nom, email, mot_de_passe, role, email_verifie_le) VALUES (:nom, :email, :mot_de_passe, :role, datetime("now"))';
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':nom' => $compte['nom'],
        ':email' => $compte['email'],
        ':mot_de_passe' => $hash,
        ':role' => $compte['role'],
    ]);
    echo $compte['email'] . " cree\n";
}

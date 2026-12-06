<?php

class ProfilController
{
    public static function afficherProfil()
    {
        $user = Utilisateur::trouver(Flight::db(), $_SESSION['user_id']);
        afficher('profil/index', [
            'titre' => 'Mon profil',
            'user' => $user,
            'erreurs' => [],
            'erreursMdp' => [],
            'donnees' => ['nom' => $user->nom, 'email' => $user->email]
        ]);
    }

    public static function modifier()
    {
        csrfVerifier($_POST['csrf'] ?? '');
        $user = Utilisateur::trouver(Flight::db(), $_SESSION['user_id']);
        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $erreurs = [];

        if ($nom === '') {
            $erreurs['nom'] = 'Le nom est obligatoire';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = 'Email invalide';
        }
        $autre = Utilisateur::trouverParEmail(Flight::db(), $email);
        if ($autre && $autre->id != $user->id) {
            $erreurs['email'] = 'Cet email est deja utilise';
        }

        if (!empty($erreurs)) {
            afficher('profil/index', [
                'titre' => 'Mon profil',
                'user' => $user,
                'erreurs' => $erreurs,
                'erreursMdp' => [],
                'donnees' => ['nom' => $nom, 'email' => $email]
            ]);
            return;
        }

        Utilisateur::modifierProfil(Flight::db(), $user->id, $nom, $email);

        if ($email !== $user->email) {
            $sql = 'UPDATE utilisateur SET email_verifie_le = NULL WHERE id = :id';
            $stmt = Flight::db()->prepare($sql);
            $stmt->execute([':id' => $user->id]);
            $jeton = Utilisateur::creerJeton(Flight::db(), $user->id, 'verification', 60);
            ecrireLien($email, '/verification/' . $jeton);
            flash('succes', 'Profil modifie. Un lien de verification a ete envoye.');
        } else {
            flash('succes', 'Profil modifie');
        }

        Flight::redirect('/profil');
    }

    public static function changerMotDePasse()
    {
        csrfVerifier($_POST['csrf'] ?? '');
        $user = Utilisateur::trouver(Flight::db(), $_SESSION['user_id']);
        $ancien = $_POST['ancien'] ?? '';
        $nouveau = $_POST['nouveau'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';
        $erreursMdp = [];

        if (!password_verify($ancien, $user->mot_de_passe)) {
            $erreursMdp['ancien'] = 'Ancien mot de passe incorrect';
        }
        if (strlen($nouveau) < 8) {
            $erreursMdp['nouveau'] = 'Le mot de passe doit contenir au moins 8 caracteres';
        }
        if ($nouveau !== $confirmation) {
            $erreursMdp['confirmation'] = 'Les mots de passe ne correspondent pas';
        }

        if (!empty($erreursMdp)) {
            afficher('profil/index', [
                'titre' => 'Mon profil',
                'user' => $user,
                'erreurs' => [],
                'erreursMdp' => $erreursMdp,
                'donnees' => ['nom' => $user->nom, 'email' => $user->email]
            ]);
            return;
        }

        Utilisateur::changerMotDePasse(Flight::db(), $user->id, $nouveau);
        flash('succes', 'Mot de passe modifie');
        Flight::redirect('/profil');
    }
}

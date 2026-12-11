<?php

class ProfilController
{
    public static function afficherProfil()
    {
        $user = UtilisateurService::trouver($_SESSION['user_id']);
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
        $user = UtilisateurService::trouver($_SESSION['user_id']);
        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $erreurs = [];

        if ($nom === '') {
            $erreurs['nom'] = 'Le nom est obligatoire';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = 'Email invalide';
        }
        $autre = UtilisateurService::trouverParEmail($email);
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

        UtilisateurService::modifierProfil($user->id, $nom, $email);

        if ($email !== $user->email) {
            UtilisateurService::effacerVerification($user->id);
            $jeton = UtilisateurService::creerJeton($user->id, 'verification', 60);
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
        $user = UtilisateurService::trouver($_SESSION['user_id']);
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

        UtilisateurService::changerMotDePasse($user->id, $nouveau);
        flash('succes', 'Mot de passe modifie');
        Flight::redirect('/profil');
    }
}

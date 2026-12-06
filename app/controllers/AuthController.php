<?php

class AuthController
{
    public static function formulaireInscription()
    {
        afficher('auth/inscription', ['titre' => 'Inscription', 'erreurs' => [], 'donnees' => []]);
    }

    public static function inscrire()
    {
        csrfVerifier($_POST['csrf'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';
        $erreurs = [];

        if ($nom === '') {
            $erreurs['nom'] = 'Le nom est obligatoire';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = 'Email invalide';
        }
        if (strlen($motDePasse) < 8) {
            $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caracteres';
        }
        if ($motDePasse !== $confirmation) {
            $erreurs['confirmation'] = 'Les mots de passe ne correspondent pas';
        }
        if (empty($erreurs['email']) && Utilisateur::trouverParEmail(Flight::db(), $email)) {
            $erreurs['email'] = 'Cet email est deja utilise';
        }

        if (!empty($erreurs)) {
            afficher('auth/inscription', [
                'titre' => 'Inscription',
                'erreurs' => $erreurs,
                'donnees' => ['nom' => $nom, 'email' => $email]
            ]);
            return;
        }

        $id = Utilisateur::creer(Flight::db(), $nom, $email, $motDePasse);
        $jeton = Utilisateur::creerJeton(Flight::db(), $id, 'verification', 60);
        $lien = '/verification/' . $jeton;
        ecrireLien($email, $lien);
        flash('succes', 'Inscription reussie. Verifiez votre email.');
        Flight::redirect('/connexion');
    }

    public static function formulaireConnexion()
    {
        afficher('auth/connexion', ['titre' => 'Connexion', 'erreur' => '']);
    }

    public static function connecter()
    {
        csrfVerifier($_POST['csrf'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        $user = Utilisateur::trouverParEmail(Flight::db(), $email);
        if ($user && $user->estBloque()) {
            afficher('auth/connexion', ['titre' => 'Connexion', 'erreur' => 'Compte bloque. Reessayez plus tard.']);
            return;
        }

        if (!$user || !password_verify($motDePasse, $user->mot_de_passe)) {
            if ($user) {
                Utilisateur::enregistrerEchec(Flight::db(), $user->id);
            }
            afficher('auth/connexion', ['titre' => 'Connexion', 'erreur' => 'Identifiants incorrects']);
            return;
        }

        Utilisateur::reinitialiserEchecs(Flight::db(), $user->id);
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user->id;
        $_SESSION['role'] = $user->role;
        Flight::redirect('/');
    }

    public static function deconnecter()
    {
        csrfVerifier($_POST['csrf'] ?? '');
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        Flight::redirect('/connexion');
    }

    public static function verifierEmail($jeton)
    {
        $user = Utilisateur::trouverParJeton(Flight::db(), $jeton, 'verification');
        if (!$user) {
            flash('erreur', 'Lien invalide ou expire');
            Flight::redirect('/connexion');
            return;
        }
        Utilisateur::marquerEmailVerifie(Flight::db(), $user->id);
        flash('succes', 'Email verifie');
        Flight::redirect('/connexion');
    }
}

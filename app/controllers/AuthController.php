<?php

class AuthController
{
    private static function afficherAutonome(string $vue, array $donnees = []): void
    {
        extract($donnees);
        include __DIR__ . '/../views/' . $vue . '.php';
    }

    public static function formulaireInscription()
    {
        self::afficherAutonome('auth/inscription', ['titre' => 'Inscription', 'erreurs' => [], 'donnees' => []]);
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
            self::afficherAutonome('auth/inscription', [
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
        self::afficherAutonome('auth/connexion', ['titre' => 'Connexion', 'erreur' => '']);
    }

    public static function connecter()
    {
        csrfVerifier($_POST['csrf'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';
        $db = Flight::db();

        $user = Utilisateur::trouverParEmail($db, $email);
        if ($user && $user->estBloque()) {
            AuditLog::enregistrer($db, 'connexion_echouee', 'Compte bloqué', $email, (int) $user->id);
            self::afficherAutonome('auth/connexion', ['titre' => 'Connexion', 'erreur' => 'Compte bloque. Reessayez plus tard.']);
            return;
        }

        if (!$user || !password_verify($motDePasse, $user->mot_de_passe)) {
            if ($user) {
                Utilisateur::enregistrerEchec($db, $user->id);
                AuditLog::enregistrer($db, 'connexion_echouee', 'Identifiants incorrects', $email, (int) $user->id);
            } else {
                AuditLog::enregistrer($db, 'connexion_echouee', 'Identifiants incorrects (email inconnu)', $email, null);
            }
            self::afficherAutonome('auth/connexion', ['titre' => 'Connexion', 'erreur' => 'Identifiants incorrects']);
            return;
        }

        Utilisateur::reinitialiserEchecs($db, $user->id);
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

    public static function formulaireOubli()
    {
        afficher('auth/oubli', ['titre' => 'Mot de passe oublie', 'message' => '']);
    }

    public static function envoyerLien()
    {
        csrfVerifier($_POST['csrf'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $user = Utilisateur::trouverParEmail(Flight::db(), $email);
        if ($user) {
            $jeton = Utilisateur::creerJeton(Flight::db(), $user->id, 'reinitialisation', 30);
            $lien = '/reinitialisation/' . $jeton;
            ecrireLien($email, $lien);
        }
        afficher('auth/oubli', ['titre' => 'Mot de passe oublie', 'message' => 'Si cet email existe, un lien a ete envoye.']);
    }

    public static function formulaireNouveau($jeton)
    {
        $user = Utilisateur::trouverParJeton(Flight::db(), $jeton, 'reinitialisation');
        if (!$user) {
            flash('erreur', 'Lien invalide ou expire');
            Flight::redirect('/connexion');
            return;
        }
        afficher('auth/nouveau_mot_de_passe', ['titre' => 'Nouveau mot de passe', 'jeton' => $jeton, 'erreurs' => []]);
    }

    public static function reinitialiser($jeton)
    {
        csrfVerifier($_POST['csrf'] ?? '');
        $user = Utilisateur::trouverParJeton(Flight::db(), $jeton, 'reinitialisation');
        if (!$user) {
            flash('erreur', 'Lien invalide ou expire');
            Flight::redirect('/connexion');
            return;
        }
        $motDePasse = $_POST['mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';
        $erreurs = [];
        if (strlen($motDePasse) < 8) {
            $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caracteres';
        }
        if ($motDePasse !== $confirmation) {
            $erreurs['confirmation'] = 'Les mots de passe ne correspondent pas';
        }
        if (!empty($erreurs)) {
            afficher('auth/nouveau_mot_de_passe', ['titre' => 'Nouveau mot de passe', 'jeton' => $jeton, 'erreurs' => $erreurs]);
            return;
        }
        Utilisateur::changerMotDePasse(Flight::db(), $user->id, $motDePasse);
        flash('succes', 'Mot de passe modifie');
        Flight::redirect('/connexion');
    }
}

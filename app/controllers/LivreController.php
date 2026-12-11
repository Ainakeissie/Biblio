<?php

class LivreController
{
    public static function liste()
    {
        $filtres = [
            'recherche' => $_GET['recherche'] ?? '',
            'categorie' => $_GET['categorie'] ?? '',
        ];
        $tri = $_GET['tri'] ?? 'titre';
        $sens = $_GET['sens'] ?? 'asc';
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $parPage = 10;

        $donnees = LivreService::liste($filtres, $tri, $sens, $page, $parPage);
        Flight::render('livres/liste', $donnees);
    }

    public static function detail($id)
    {
        $livre = LivreService::trouver($id);
        if ($livre === null) {
            Flight::notFound();
            return;
        }
        $retour = '/livres';
        $query = http_build_query([
            'recherche' => $_GET['recherche'] ?? '',
            'categorie' => $_GET['categorie'] ?? '',
            'tri' => $_GET['tri'] ?? 'titre',
            'sens' => $_GET['sens'] ?? 'asc',
            'page' => $_GET['page'] ?? 1,
        ]);
        if ($query !== '') {
            $retour = '/livres?' . $query;
        }
        Flight::render('livres/detail', ['livre' => $livre, 'retour' => $retour]);
    }

    public static function formulaireAjout()
    {
        self::verifierGestionnaire();
        Flight::render('livres/formulaire', [
            'titrePage' => 'Ajouter un livre',
            'action' => '/livres/ajouter',
            'donnees' => ['titre' => '', 'auteur' => '', 'categorie' => '', 'isbn' => '', 'annee' => '', 'description' => ''],
            'erreurs' => []
        ]);
    }

    public static function ajouter()
    {
        self::verifierGestionnaire();
        self::verifierCsrf();
        $donnees = self::lireSaisie();
        $erreurs = self::valider($donnees);
        if (!empty($erreurs)) {
            Flight::render('livres/formulaire', [
                'titrePage' => 'Ajouter un livre',
                'action' => '/livres/ajouter',
                'donnees' => $donnees,
                'erreurs' => $erreurs
            ]);
            return;
        }
        if ($donnees['annee'] === '') { $donnees['annee'] = null; }
        if ($donnees['isbn'] === '') { $donnees['isbn'] = null; }
        if ($donnees['categorie'] === '') { $donnees['categorie'] = null; }
        if ($donnees['description'] === '') { $donnees['description'] = null; }
        $id = LivreService::creer($donnees);
        $_SESSION['flash'] = ['type' => 'succes', 'message' => 'Livre enregistre'];
        Flight::redirect('/livres/' . $id);
    }

    public static function formulaireModif($id)
    {
        self::verifierGestionnaire();
        $livre = LivreService::trouver($id);
        if ($livre === null) {
            Flight::notFound();
            return;
        }
        $donnees = [
            'titre' => $livre->titre,
            'auteur' => $livre->auteur,
            'categorie' => $livre->categorie ?? '',
            'isbn' => $livre->isbn ?? '',
            'annee' => $livre->annee ?? '',
            'description' => $livre->description ?? '',
        ];
        Flight::render('livres/formulaire', [
            'titrePage' => 'Modifier un livre',
            'action' => '/livres/' . $livre->id . '/modifier',
            'donnees' => $donnees,
            'erreurs' => []
        ]);
    }

    public static function modifier($id)
    {
        self::verifierGestionnaire();
        self::verifierCsrf();
        $livre = LivreService::trouver($id);
        if ($livre === null) {
            Flight::notFound();
            return;
        }
        $donnees = self::lireSaisie();
        $erreurs = self::valider($donnees, (int) $id);
        if (!empty($erreurs)) {
            Flight::render('livres/formulaire', [
                'titrePage' => 'Modifier un livre',
                'action' => '/livres/' . $id . '/modifier',
                'donnees' => $donnees,
                'erreurs' => $erreurs
            ]);
            return;
        }
        if ($donnees['annee'] === '') { $donnees['annee'] = null; }
        if ($donnees['isbn'] === '') { $donnees['isbn'] = null; }
        if ($donnees['categorie'] === '') { $donnees['categorie'] = null; }
        if ($donnees['description'] === '') { $donnees['description'] = null; }
        LivreService::modifier((int) $id, $donnees);
        $_SESSION['flash'] = ['type' => 'succes', 'message' => 'Livre enregistre'];
        Flight::redirect('/livres/' . $id);
    }

    private static function lireSaisie()
    {
        return [
            'titre' => trim($_POST['titre'] ?? ''),
            'auteur' => trim($_POST['auteur'] ?? ''),
            'categorie' => trim($_POST['categorie'] ?? ''),
            'isbn' => trim($_POST['isbn'] ?? ''),
            'annee' => trim($_POST['annee'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];
    }

    private static function verifierCsrf()
    {
        $jeton = $_POST['csrf'] ?? '';
        if (empty($jeton) || empty($_SESSION['csrf']) || $jeton !== $_SESSION['csrf']) {
            Flight::halt(403, 'Acces refuse');
        }
    }

    private static function verifierGestionnaire()
    {
        if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'gestionnaire' && $_SESSION['role'] !== 'admin')) {
            Flight::halt(403, 'Acces refuse');
        }
    }

    private static function valider($donnees, $id = null)
    {
        $erreurs = [];
        if ($donnees['titre'] === '') {
            $erreurs['titre'] = 'Le titre est obligatoire';
        }
        if ($donnees['auteur'] === '') {
            $erreurs['auteur'] = "L'auteur est obligatoire";
        }
        if ($donnees['annee'] !== '') {
            if (!ctype_digit($donnees['annee']) || (int) $donnees['annee'] < 0 || (int) $donnees['annee'] > 2026) {
                $erreurs['annee'] = "L'annee n'est pas valide";
            }
        }
        if ($donnees['isbn'] !== '') {
            if (LivreService::isbnExiste($donnees['isbn'], $id)) {
                $erreurs['isbn'] = 'Cet ISBN est deja utilise';
            }
        }
        if ($donnees['annee'] === '') {
            $donnees['annee'] = null;
        }
        return $erreurs;
    }

    public static function archiver($id)
    {
        self::verifierGestionnaire();
        self::verifierCsrf();
        $livre = LivreService::trouver($id);
        if ($livre === null) {
            Flight::notFound();
            return;
        }
        LivreService::archiver($id);
        AuditLog::enregistrer(
            Flight::db(),
            'suppression_logique',
            'Livre archivé: ' . $livre->titre,
            'livre#' . (int) $id,
            (int) idConnecte()
        );
        $_SESSION['flash'] = ['type' => 'succes', 'message' => 'Livre archive'];
        Flight::redirect('/livres');
    }

    public static function corbeille()
    {
        self::verifierGestionnaire();
        $livres = LivreService::listerArchives();
        Flight::render('livres/corbeille', ['livres' => $livres]);
    }

    public static function restaurer($id)
    {
        self::verifierGestionnaire();
        self::verifierCsrf();
        $livre = LivreService::trouverAvecArchives($id);
        if ($livre === null) {
            Flight::notFound();
            return;
        }
        LivreService::restaurer($id);
        $_SESSION['flash'] = ['type' => 'succes', 'message' => 'Livre restaure'];
        Flight::redirect('/livres/corbeille');
    }

    public static function supprimerDefinitivement($id)
    {
        self::verifierGestionnaire();
        self::verifierCsrf();
        $livre = LivreService::trouverAvecArchives($id);
        if ($livre === null || $livre->archive_le === null) {
            Flight::notFound();
            return;
        }
        try {
            LivreService::supprimerDefinitivement($id);
            AuditLog::enregistrer(
                Flight::db(),
                'suppression_definitive',
                'Livre supprimé définitivement: ' . $livre->titre,
                'livre#' . (int) $id,
                (int) idConnecte()
            );
            $_SESSION['flash'] = ['type' => 'succes', 'message' => 'Livre supprimé définitivement'];
        } catch (PDOException $e) {
            $_SESSION['flash'] = ['type' => 'erreur', 'message' => 'Suppression impossible : ce livre est lié à des emprunts ou des ventes.'];
        }
        Flight::redirect('/livres/corbeille');
    }
}

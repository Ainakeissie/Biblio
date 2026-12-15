<?php

Flight::route('GET /', function () {
    $livresCatalogue = LivreService::lister([], 'titre', 'asc', 1, 100);
    $livresNouveautes = LivreService::lister([], 'annee', 'desc', 1, 16);
    $categories = LivreService::categories();
    $nbLivres = LivreService::compter([]);
    $nbCategories = count($categories);
    $nbEmprunts = EmpruntService::compter();
    $nbMembres = UtilisateurService::compter();

    extract([
        'titre' => 'Biblio — Portail de la bibliothèque',
        'livresCatalogue' => $livresCatalogue,
        'livresNouveautes' => $livresNouveautes,
        'categories' => $categories,
        'nbLivres' => $nbLivres,
        'nbCategories' => $nbCategories,
        'nbEmprunts' => $nbEmprunts,
        'nbMembres' => $nbMembres,
    ]);
    include __DIR__ . '/../views/accueil.php';
});

Flight::route('GET /inscription', [AuthController::class, 'formulaireInscription']);
Flight::route('POST /inscription', [AuthController::class, 'inscrire']);
Flight::route('GET /connexion', [AuthController::class, 'formulaireConnexion']);
Flight::route('POST /connexion', [AuthController::class, 'connecter']);
Flight::route('POST /deconnexion', [AuthController::class, 'deconnecter']);
Flight::route('GET /verification/@jeton', [AuthController::class, 'verifierEmail']);
Flight::route('GET /mot-de-passe-oublie', [AuthController::class, 'formulaireOubli']);
Flight::route('POST /mot-de-passe-oublie', [AuthController::class, 'envoyerLien']);
Flight::route('GET /reinitialisation/@jeton', [AuthController::class, 'formulaireNouveau']);
Flight::route('POST /reinitialisation/@jeton', [AuthController::class, 'reinitialiser']);

Flight::group('', function () {
    Flight::route('GET /profil', [ProfilController::class, 'afficherProfil']);
    Flight::route('POST /profil', [ProfilController::class, 'modifier']);
    Flight::route('POST /profil/mot-de-passe', [ProfilController::class, 'changerMotDePasse']);
}, [new AuthMiddleware()]);

require __DIR__ . '/routes_livres.php';

Flight::group('', function () {
    Flight::route('GET /categories', [CategorieController::class, 'liste']);
    Flight::route('POST /categories', [CategorieController::class, 'ajouter']);
}, [new GestionnaireMiddleware()]);

Flight::group('', function () {
    Flight::route('GET /emprunts', [EmpruntController::class, 'liste']);
}, [new GestionnaireMiddleware()]);

Flight::group('', function () {
    Flight::route('GET /membres', [MembreController::class, 'liste']);
    Flight::route('GET /membres/@id:[0-9]+', [MembreController::class, 'detail']);
}, [new GestionnaireMiddleware()]);

Flight::group('', function () {
    Flight::route('GET /tableau-de-bord', [TableauDeBordController::class, 'afficher']);
}, [new GestionnaireMiddleware()]);

Flight::group('', function () {
    Flight::route('GET /mes-emprunts', [EmpruntController::class, 'mesEmprunts']);
}, [new AuthMiddleware()]);

// Flight::route('GET /livres/ajouter', [LivreController::class, 'formulaireAjout'])->addMiddleware(GestionnaireMiddleware::class);
// Flight::route('GET /admin/utilisateurs', [AdminController::class, 'liste'])->addMiddleware(AdminMiddleware::class);

Flight::route('GET /admin/utilisateurs', [AdminController::class, 'liste'])->addMiddleware(AdminMiddleware::class);
Flight::route('POST /admin/utilisateurs/@id:[0-9]+/role', [AdminController::class, 'changerRole'])->addMiddleware(AdminMiddleware::class);
Flight::route('GET /admin/journal', [AdminController::class, 'journal'])->addMiddleware(AdminMiddleware::class);

Flight::route('GET /emprunts/nouveau', [EmpruntController::class, 'formulaireNouveau'])->addMiddleware(GestionnaireMiddleware::class);
Flight::route('POST /emprunts', [EmpruntController::class, 'enregistrer'])->addMiddleware(GestionnaireMiddleware::class);
Flight::route('GET /emprunts/@id:[0-9]+', [EmpruntController::class, 'detail'])->addMiddleware(AuthMiddleware::class);
Flight::route('POST /emprunts/@id:[0-9]+/lignes/@ligneId:[0-9]+/retour', [EmpruntController::class, 'retour'])->addMiddleware(GestionnaireMiddleware::class);

Flight::route('GET /ventes/nouvelle', [VenteController::class, 'formulaireNouvelle'])->addMiddleware(GestionnaireMiddleware::class);
Flight::route('POST /ventes', [VenteController::class, 'enregistrer'])->addMiddleware(GestionnaireMiddleware::class);
Flight::route('GET /ventes/@id:[0-9]+', [VenteController::class, 'detail'])->addMiddleware(AuthMiddleware::class);
Flight::route('POST /ventes/@id:[0-9]+/statut', [VenteController::class, 'changerStatut'])->addMiddleware(GestionnaireMiddleware::class);

Flight::route('POST /livres/@id:[0-9]+/supprimer', [LivreController::class, 'supprimerDefinitivement'])->addMiddleware(GestionnaireMiddleware::class);

Flight::map('notFound', function () {
    http_response_code(404);
    Flight::response()->status(404);
    $titre = 'Page introuvable — Biblio';
    $pageCourante = '404';
    include __DIR__ . '/../views/erreurs/404.php';
});

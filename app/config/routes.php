<?php

Flight::route('GET /', function () {
    afficher('accueil', ['titre' => 'Accueil']);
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

// Flight::route('GET /livres/ajouter', [LivreController::class, 'formulaireAjout'])->addMiddleware(GestionnaireMiddleware::class);
// Flight::route('GET /admin/utilisateurs', [AdminController::class, 'liste'])->addMiddleware(AdminMiddleware::class);

Flight::route('GET /emprunts/nouveau', [EmpruntController::class, 'formulaireNouveau'])->addMiddleware(GestionnaireMiddleware::class);
Flight::route('POST /emprunts', [EmpruntController::class, 'enregistrer'])->addMiddleware(GestionnaireMiddleware::class);
Flight::route('GET /emprunts/@id:[0-9]+', [EmpruntController::class, 'detail'])->addMiddleware(AuthMiddleware::class);
Flight::route('POST /emprunts/@id:[0-9]+/lignes/@ligneId:[0-9]+/retour', [EmpruntController::class, 'retour'])->addMiddleware(GestionnaireMiddleware::class);

Flight::map('notFound', function () {
    Flight::response()->status(404);
    afficher('erreurs/404', ['titre' => 'Page introuvable']);
});

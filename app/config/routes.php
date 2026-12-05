<?php

Flight::route('GET /', function () {
    afficher('accueil', ['titre' => 'Accueil']);
});

Flight::map('notFound', function () {
    Flight::response()->status(404);
    afficher('erreurs/404', ['titre' => 'Page introuvable']);
});

Flight::route('GET /inscription', [AuthController::class, 'formulaireInscription']);
Flight::route('POST /inscription', [AuthController::class, 'inscrire']);

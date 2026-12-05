<?php

Flight::route('GET /', function () {
    afficher('accueil', ['titre' => 'Accueil']);
});

Flight::map('notFound', function () {
    Flight::response()->status(404);
    afficher('erreurs/404', ['titre' => 'Page introuvable']);
});

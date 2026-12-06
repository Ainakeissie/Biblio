<?php
Flight::route('GET /', function () {
    afficher('accueil');
});

Flight::route('GET /livres', function () {
    echo 'Liste des livres';
});

Flight::map('notFound', function () {
    http_response_code(404);
    afficher('erreurs/404');
});
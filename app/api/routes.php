<?php

Flight::group('/api/v1', function () {
    Flight::route('GET /ventes', [VenteControllerV1::class, 'lister']);
    Flight::route('GET /ventes/@id:[0-9]+', [VenteControllerV1::class, 'lire']);
    Flight::route('POST /ventes', [VenteControllerV1::class, 'creer']);
    Flight::route('PUT /ventes/@id:[0-9]+', [VenteControllerV1::class, 'modifier']);
    Flight::route('DELETE /ventes/@id:[0-9]+', [VenteControllerV1::class, 'supprimer']);
});

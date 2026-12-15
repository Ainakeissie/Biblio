<?php

Flight::group('/api/v1', function () {
    Flight::route('GET /ventes', [VenteControllerV1::class, 'lister']);
    Flight::route('GET /ventes/@id:[0-9]+', [VenteControllerV1::class, 'lire']);
});

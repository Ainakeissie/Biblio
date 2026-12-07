<?php

Flight::route('GET /livres', [LivreController::class, 'liste']);
Flight::route('GET /livres/ajouter', [LivreController::class, 'formulaireAjout']);
Flight::route('POST /livres/ajouter', [LivreController::class, 'ajouter']);
Flight::route('GET /livres/corbeille', [LivreController::class, 'corbeille']);
Flight::route('POST /livres/@id:[0-9]+/restaurer', [LivreController::class, 'restaurer']);
Flight::route('GET /livres/@id:[0-9]+', [LivreController::class, 'detail']);
Flight::route('GET /livres/@id:[0-9]+/modifier', [LivreController::class, 'formulaireModif']);
Flight::route('POST /livres/@id:[0-9]+/modifier', [LivreController::class, 'modifier']);
Flight::route('POST /livres/@id:[0-9]+/archiver', [LivreController::class, 'archiver']);

// A activer avec les middlewares d'Aina :
// Flight::route('GET /livres/ajouter', [LivreController::class, 'formulaireAjout'])->addMiddleware(GestionnaireMiddleware::class);
// Flight::route('POST /livres/ajouter', [LivreController::class, 'ajouter'])->addMiddleware(GestionnaireMiddleware::class);
// Flight::route('GET /livres/corbeille', [LivreController::class, 'corbeille'])->addMiddleware(GestionnaireMiddleware::class);
// Flight::route('POST /livres/@id:[0-9]+/restaurer', [LivreController::class, 'restaurer'])->addMiddleware(GestionnaireMiddleware::class);
// Flight::route('GET /livres/@id:[0-9]+/modifier', [LivreController::class, 'formulaireModif'])->addMiddleware(GestionnaireMiddleware::class);
// Flight::route('POST /livres/@id:[0-9]+/modifier', [LivreController::class, 'modifier'])->addMiddleware(GestionnaireMiddleware::class);
// Flight::route('POST /livres/@id:[0-9]+/archiver', [LivreController::class, 'archiver'])->addMiddleware(GestionnaireMiddleware::class);

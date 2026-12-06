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

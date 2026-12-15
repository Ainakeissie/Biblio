<?php

class MembreController
{
    public static function liste()
    {
        $recherche = trim($_GET['recherche'] ?? '');
        Flight::render('membres/liste', [
            'membres' => UtilisateurService::listerAvecEmprunts($recherche),
            'recherche' => $recherche,
        ]);
    }

    public static function detail(string $id): void
    {
        $membreId = (int) $id;
        $membre = UtilisateurService::trouverMembre($membreId);
        if ($membre === null) {
            Flight::notFound();
            return;
        }
        Flight::render('membres/detail', [
            'membre' => $membre,
            'emprunts' => EmpruntService::lister(['membre_id' => $membreId]),
        ]);
    }
}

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
}

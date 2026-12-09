<?php

class EmpruntController
{
    public static function liste()
    {
        $filtres = [
            'membre_id' => $_GET['membre_id'] ?? '',
            'statut' => $_GET['statut'] ?? '',
        ];
        if (!in_array($filtres['statut'], ['en_cours', 'en_retard', 'termine'], true)) {
            $filtres['statut'] = '';
        }
        Flight::render('emprunts/liste', [
            'emprunts' => Emprunt::lister(Flight::db(), $filtres),
            'membres' => Utilisateur::listerMembres(Flight::db()),
            'filtres' => $filtres,
        ]);
    }

    public static function mesEmprunts()
    {
        $emprunts = Emprunt::lister(Flight::db(), ['membre_id' => idConnecte()]);
        Flight::render('emprunts/mes_emprunts', ['emprunts' => $emprunts]);
    }
}

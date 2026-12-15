<?php

class TableauDeBordController
{
    public static function afficher(): void
    {
        $indicateurs = [
            'livres_total' => LivreService::compter([]),
            'livres_disponibles' => LivreService::compterDisponibles(),
            'livres_empruntes' => LivreService::compterEmpruntes(),
            'emprunts_en_cours' => EmpruntService::compter(['statut' => 'en_cours']),
            'emprunts_en_retard' => EmpruntService::compter(['statut' => 'en_retard']),
            'membres' => UtilisateurService::compterMembres(),
        ];

        Flight::render('tableau_de_bord/index', [
            'indicateurs' => $indicateurs,
        ]);
    }
}

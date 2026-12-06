<?php

class LivreController
{
    public static function liste()
    {
        $filtres = [
            'recherche' => $_GET['recherche'] ?? '',
            'categorie' => $_GET['categorie'] ?? '',
        ];
        $tri = $_GET['tri'] ?? 'titre';
        $sens = $_GET['sens'] ?? 'asc';
        $page = (int) ($_GET['page'] ?? 1);
        $parPage = 10;

        $donnees = LivreService::liste($filtres, $tri, $sens, $page, $parPage);
        Flight::render('livres/liste', $donnees);
    }

    public static function detail($id)
    {
        $livre = LivreService::trouver($id);
        if ($livre === null) {
            Flight::notFound();
            return;
        }
        $retour = '/livres';
        $query = http_build_query([
            'recherche' => $_GET['recherche'] ?? '',
            'categorie' => $_GET['categorie'] ?? '',
            'tri' => $_GET['tri'] ?? 'titre',
            'sens' => $_GET['sens'] ?? 'asc',
            'page' => $_GET['page'] ?? 1,
        ]);
        if ($query !== '') {
            $retour = '/livres?' . $query;
        }
        Flight::render('livres/detail', ['livre' => $livre, 'retour' => $retour]);
    }
}

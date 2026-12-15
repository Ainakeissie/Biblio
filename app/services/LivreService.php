<?php

class LivreService
{
    public static function liste($filtres, $tri, $sens, $page, $parPage)
    {
        $livres = Livre::lister(Flight::db(), $filtres, $tri, $sens, $page, $parPage);
        $total = Livre::compter(Flight::db(), $filtres);
        $nbPages = max(1, (int) ceil($total / $parPage));
        $categories = self::categories();
        return [
            'livres' => $livres,
            'categories' => $categories,
            'filtres' => $filtres,
            'tri' => $tri,
            'sens' => $sens,
            'page' => $page,
            'nbPages' => $nbPages,
        ];
    }

    public static function lister($filtres, $tri = 'titre', $sens = 'asc', $page = 1, $parPage = 10)
    {
        return Livre::lister(Flight::db(), $filtres, $tri, $sens, (int) $page, (int) $parPage);
    }

    public static function compter($filtres)
    {
        return Livre::compter(Flight::db(), $filtres);
    }

    public static function trouver($id)
    {
        return Livre::trouver(Flight::db(), (int) $id);
    }

    public static function categories()
    {
        return Livre::categories(Flight::db());
    }

    public static function trouverAvecArchives($id)
    {
        return Livre::trouver(Flight::db(), (int) $id, true);
    }

    public static function creer($donnees)
    {
        return Livre::creer(Flight::db(), $donnees);
    }

    public static function modifier($id, $donnees)
    {
        Livre::modifier(Flight::db(), (int) $id, $donnees);
    }

    public static function archiver($id)
    {
        Livre::archiver(Flight::db(), (int) $id);
    }

    public static function restaurer($id)
    {
        Livre::restaurer(Flight::db(), (int) $id);
    }

    public static function isbnExiste($isbn, $saufId = null)
    {
        return Livre::isbnExiste(Flight::db(), $isbn, $saufId);
    }

    public static function listerArchives()
    {
        return Livre::listerArchives(Flight::db());
    }

    public static function supprimerDefinitivement($id)
    {
        Livre::supprimerDefinitivement(Flight::db(), (int) $id);
    }

    public static function compterDisponibles()
    {
        return Livre::compterDisponibles(Flight::db());
    }

    public static function compterEmpruntes()
    {
        return Livre::compterEmpruntes(Flight::db());
    }
}

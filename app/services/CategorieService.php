<?php

class CategorieService
{
    public static function lister()
    {
        return Categorie::lister(Flight::db());
    }

    public static function nomExiste($nom)
    {
        return Categorie::nomExiste(Flight::db(), (string) $nom);
    }

    public static function creer($nom)
    {
        return Categorie::creer(Flight::db(), (string) $nom);
    }
}

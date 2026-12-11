<?php

class EmpruntService
{
    public static function creer($utilisateurId, $enregistrePar, $livreIds, $dateRetourPrevue)
    {
        return Emprunt::creer(Flight::db(), (int) $utilisateurId, (int) $enregistrePar, $livreIds, (string) $dateRetourPrevue);
    }

    public static function trouver($id)
    {
        return Emprunt::trouver(Flight::db(), (int) $id);
    }

    public static function lignes($empruntId)
    {
        return Emprunt::lignes(Flight::db(), (int) $empruntId);
    }

    public static function ligneAppartient($ligneId, $empruntId)
    {
        return Emprunt::ligneAppartient(Flight::db(), (int) $ligneId, (int) $empruntId);
    }

    public static function retourner($ligneId)
    {
        Emprunt::retourner(Flight::db(), (int) $ligneId);
    }

    public static function livresDisponibles($recherche = '')
    {
        return Emprunt::livresDisponibles(Flight::db(), (string) $recherche);
    }

    public static function livreEstEmprunte($livreId)
    {
        return Emprunt::livreEstEmprunte(Flight::db(), (int) $livreId);
    }

    public static function historiqueLivre($livreId)
    {
        return Emprunt::historiqueLivre(Flight::db(), (int) $livreId);
    }

    public static function lister($filtres = [])
    {
        return Emprunt::lister(Flight::db(), $filtres);
    }

    public static function compter($filtres = [])
    {
        return Emprunt::compter(Flight::db(), $filtres);
    }
}

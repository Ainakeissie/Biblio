<?php

class UtilisateurService
{
    public static function trouver($id)
    {
        return Utilisateur::trouver(Flight::db(), (int) $id);
    }

    public static function trouverParEmail($email)
    {
        return Utilisateur::trouverParEmail(Flight::db(), $email);
    }

    public static function creer($nom, $email, $motDePasse)
    {
        return Utilisateur::creer(Flight::db(), $nom, $email, $motDePasse);
    }

    public static function enregistrerEchec($id)
    {
        Utilisateur::enregistrerEchec(Flight::db(), (int) $id);
    }

    public static function reinitialiserEchecs($id)
    {
        Utilisateur::reinitialiserEchecs(Flight::db(), (int) $id);
    }

    public static function creerJeton($id, $type, $dureeMinutes)
    {
        return Utilisateur::creerJeton(Flight::db(), (int) $id, $type, (int) $dureeMinutes);
    }

    public static function trouverParJeton($jeton, $type)
    {
        return Utilisateur::trouverParJeton(Flight::db(), $jeton, $type);
    }

    public static function marquerEmailVerifie($id)
    {
        Utilisateur::marquerEmailVerifie(Flight::db(), (int) $id);
    }

    public static function effacerVerification($id)
    {
        Utilisateur::effacerVerification(Flight::db(), (int) $id);
    }

    public static function changerMotDePasse($id, $nouveau)
    {
        Utilisateur::changerMotDePasse(Flight::db(), (int) $id, $nouveau);
    }

    public static function modifierProfil($id, $nom, $email)
    {
        Utilisateur::modifierProfil(Flight::db(), (int) $id, $nom, $email);
    }

    public static function listerMembres()
    {
        return Utilisateur::listerMembres(Flight::db());
    }

    public static function trouverMembre($id)
    {
        return Utilisateur::trouverMembre(Flight::db(), (int) $id);
    }

    public static function listerAvecEmprunts($recherche = '')
    {
        return Utilisateur::listerAvecEmprunts(Flight::db(), (string) $recherche);
    }

    public static function lister($recherche = '')
    {
        return Utilisateur::lister(Flight::db(), (string) $recherche);
    }

    public static function changerRole($id, $role)
    {
        Utilisateur::changerRole(Flight::db(), (int) $id, (string) $role);
    }

    public static function compterAdmins()
    {
        return Utilisateur::compterAdmins(Flight::db());
    }

    public static function compter()
    {
        return Utilisateur::compter(Flight::db());
    }

    public static function compterMembres()
    {
        return Utilisateur::compterMembres(Flight::db());
    }
}

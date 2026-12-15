<?php

/**
 * Façade pour les opérations de vente.
 * La logique métier reste centralisée dans Vente afin que le stock et
 * l'historique des statuts soient toujours mis à jour ensemble.
 */
class CommandeModel
{
    public const STATUT_EN_ATTENTE = Vente::STATUT_EN_ATTENTE;
    public const STATUT_CONFIRMEE = Vente::STATUT_CONFIRMEE;
    public const STATUT_ANNULEE = Vente::STATUT_ANNULEE;
    public const TRANSITIONS = Vente::TRANSITIONS;

    public static function construireFiltres($filtre, $dateDebut, $dateFin)
    {
        return Vente::construireFiltres($filtre, $dateDebut, $dateFin);
    }

    public static function lister($db, $where, $params, $limit, $offset)
    {
        return Vente::lister($db, $where, $params, $limit, $offset);
    }

    public static function compter($db, $where, $params)
    {
        return Vente::compter($db, $where, $params);
    }

    public static function totalSelection($db, $where, $params)
    {
        return Vente::totalSelection($db, $where, $params);
    }

    public static function trouver($db, $id)
    {
        return Vente::trouver($db, $id);
    }

    public static function lignes($db, $venteId)
    {
        return Vente::lignes($db, $venteId);
    }

    public static function livresAVendre($db)
    {
        return Vente::livresAVendre($db);
    }

    public static function valider(PDO $db, array $data, bool $creation = false, ?string $statutActuel = null): array
    {
        return Vente::valider($db, $data, $creation, $statutActuel);
    }

    public static function creer($db, $utilisateurId, $enregistrePar, $lignes, $statut = self::STATUT_CONFIRMEE)
    {
        return Vente::creer($db, $utilisateurId, $enregistrePar, $lignes, $statut);
    }

    public static function changerStatut($db, $venteId, $nouveauStatut, $utilisateurId)
    {
        return Vente::changerStatut($db, $venteId, $nouveauStatut, $utilisateurId);
    }

    public static function annuler($db, $venteId, $utilisateurId)
    {
        return Vente::changerStatut($db, $venteId, self::STATUT_ANNULEE, $utilisateurId);
    }

    public static function historique($db, $venteId)
    {
        return Vente::historique($db, $venteId);
    }

    public static function statutsPossibles($statutActuel)
    {
        return Vente::statutsPossibles($statutActuel);
    }
}

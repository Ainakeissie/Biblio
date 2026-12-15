<?php

class VenteControllerV1
{
    public static function lister(): void
    {
        $db = Flight::db();

        // SQLite accepte LIMIT -1 pour retourner toutes les lignes.
        $ventes = CommandeModel::lister($db, '', [], -1, 0);
        Flight::json($ventes);
    }

    public static function lire(int $id): void
    {
        $vente = CommandeModel::trouver(Flight::db(), $id);
        if ($vente === null) {
            Flight::json(['erreur' => 'Vente introuvable.'], 404);
            return;
        }

        Flight::json($vente);
    }
}

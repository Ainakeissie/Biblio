<?php

class VenteControllerV1
{
    public static function lister(): void
    {
        $db = Flight::db();

        // SQLite accepte LIMIT -1 pour retourner toutes les lignes.
        $ventes = CommandeModel::lister($db, '', [], -1, 0);
        Reponse::ok($ventes);
    }

    public static function lire(string $id): void
    {
        $id = (int) $id;
        $vente = CommandeModel::trouver(Flight::db(), $id);
        if ($vente === null) {
            Reponse::erreur('Vente introuvable', 404);
            return;
        }

        Reponse::ok($vente);
    }

    public static function creer(): void
    {
        $acteurId = self::acteurGestionnaire();
        if ($acteurId === null) {
            return;
        }

        $data = self::lireCorpsJson();
        if ($data === null) {
            return;
        }

        $db = Flight::db();
        $erreurs = CommandeModel::valider($db, $data, true);
        if ($erreurs !== []) {
            self::repondreErreursValidation($erreurs);
            return;
        }

        try {
            $statut = $data['statut'] ?? CommandeModel::STATUT_CONFIRMEE;
            $id = CommandeModel::creer($db, (int) $data['utilisateur_id'], $acteurId, $data['lignes'], $statut);
            $vente = CommandeModel::trouver($db, $id);
            Flight::response()->header('Location', '/api/v1/ventes/' . $id);
            Reponse::ok($vente, 201);
        } catch (RuntimeException $e) {
            Reponse::erreur($e->getMessage(), 400);
        } catch (PDOException $e) {
            Reponse::erreur('Données de vente invalides', 400);
        }
    }

    public static function modifier(string $id): void
    {
        $id = (int) $id;
        // Les lignes et les prix sont des instantanés de vente ; seul le statut
        // peut changer, via la machine à états du modèle Vente.
        $acteurId = self::acteurGestionnaire();
        if ($acteurId === null) {
            return;
        }

        $db = Flight::db();
        $vente = CommandeModel::trouver($db, $id);
        if ($vente === null) {
            Reponse::erreur('Vente introuvable', 404);
            return;
        }

        $data = self::lireCorpsJson();
        if ($data === null) {
            return;
        }

        $erreurs = CommandeModel::valider($db, $data, false, (string) $vente->statut);
        if ($erreurs !== []) {
            self::repondreErreursValidation($erreurs);
            return;
        }

        $nouveauStatut = $data['statut'];
        if ($nouveauStatut === $vente->statut) {
            Reponse::ok($vente);
            return;
        }

        try {
            CommandeModel::changerStatut($db, $id, $nouveauStatut, $acteurId);
            Reponse::ok(CommandeModel::trouver($db, $id));
        } catch (RuntimeException $e) {
            Reponse::erreur($e->getMessage(), 400);
        }
    }

    public static function supprimer(string $id): void
    {
        $id = (int) $id;
        // Une suppression annule la vente afin de restituer le stock et garder
        // l'historique, au lieu d'effacer la trace comptable.
        $acteurId = self::acteurGestionnaire();
        if ($acteurId === null) {
            return;
        }

        $db = Flight::db();
        $vente = CommandeModel::trouver($db, $id);
        if ($vente === null) {
            Reponse::erreur('Vente introuvable', 404);
            return;
        }

        if ($vente->statut !== CommandeModel::STATUT_ANNULEE) {
            try {
                CommandeModel::annuler($db, $id, $acteurId);
            } catch (RuntimeException $e) {
                Reponse::erreur($e->getMessage(), 400);
                return;
            }
        }

        Flight::response()->status(204);
    }

    private static function lireCorpsJson(): ?array
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return null;
        }

        return $data;
    }

    private static function repondreErreursValidation(array $erreurs): void
    {
        $messages = [];
        foreach ($erreurs as $champ => $message) {
            $messages[] = $champ . ' : ' . $message;
        }
        Reponse::erreur(implode('; ', $messages), 400);
    }

    private static function acteurGestionnaire(): ?int
    {
        $id = idConnecte();
        if ($id === null || !estGestionnaire()) {
            Reponse::erreur('Accès réservé aux gestionnaires', 403);
            return null;
        }

        return (int) $id;
    }
}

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

    public static function lire(int $id): void
    {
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

        $utilisateurId = filter_var($data['utilisateur_id'] ?? null, FILTER_VALIDATE_INT);
        $lignes = $data['lignes'] ?? null;
        $statut = $data['statut'] ?? CommandeModel::STATUT_CONFIRMEE;

        if ($utilisateurId === false || $utilisateurId === null || $utilisateurId < 1) {
            Reponse::erreur('utilisateur_id doit être un entier positif', 400);
            return;
        }
        if (!is_array($lignes) || $lignes === []) {
            Reponse::erreur('Ajoutez au moins une ligne de vente', 400);
            return;
        }
        if (!in_array($statut, [CommandeModel::STATUT_EN_ATTENTE, CommandeModel::STATUT_CONFIRMEE], true)) {
            Reponse::erreur('Statut initial invalide', 400);
            return;
        }

        $livresVus = [];
        foreach ($lignes as $ligne) {
            if (!is_array($ligne)) {
                Reponse::erreur('Chaque ligne doit contenir livre_id et quantite', 400);
                return;
            }

            $livreId = filter_var($ligne['livre_id'] ?? null, FILTER_VALIDATE_INT);
            $quantite = filter_var($ligne['quantite'] ?? null, FILTER_VALIDATE_INT);
            if ($livreId === false || $livreId === null || $livreId < 1
                || $quantite === false || $quantite === null || $quantite < 1) {
                Reponse::erreur('Chaque ligne doit avoir un livre_id et une quantite positifs', 400);
                return;
            }
            if (isset($livresVus[$livreId])) {
                Reponse::erreur('Un même livre ne peut apparaître qu’une fois', 400);
                return;
            }
            $livresVus[$livreId] = true;
        }

        try {
            $db = Flight::db();
            $id = CommandeModel::creer($db, (int) $utilisateurId, $acteurId, $lignes, $statut);
            $vente = CommandeModel::trouver($db, $id);
            Flight::response()->header('Location', '/api/v1/ventes/' . $id);
            Reponse::ok($vente, 201);
        } catch (RuntimeException $e) {
            Reponse::erreur($e->getMessage(), 400);
        } catch (PDOException $e) {
            Reponse::erreur('Données de vente invalides', 400);
        }
    }

    public static function modifier(int $id): void
    {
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

        $nouveauStatut = $data['statut'] ?? null;
        if (!is_string($nouveauStatut) || $nouveauStatut === '') {
            Reponse::erreur('Le champ statut est obligatoire', 400);
            return;
        }
        if ($nouveauStatut === $vente->statut) {
            Reponse::ok($vente);
            return;
        }
        if (!in_array($nouveauStatut, CommandeModel::statutsPossibles($vente->statut), true)) {
            Reponse::erreur('Transition de statut non autorisée', 400);
            return;
        }

        try {
            CommandeModel::changerStatut($db, $id, $nouveauStatut, $acteurId);
            Reponse::ok(CommandeModel::trouver($db, $id));
        } catch (RuntimeException $e) {
            Reponse::erreur($e->getMessage(), 400);
        }
    }

    public static function supprimer(int $id): void
    {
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

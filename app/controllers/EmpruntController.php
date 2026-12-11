<?php

class EmpruntController
{
    public static function liste()
    {
        $filtres = [
            'membre_id' => $_GET['membre_id'] ?? '',
            'statut' => $_GET['statut'] ?? '',
        ];
        if (!in_array($filtres['statut'], ['en_cours', 'en_retard', 'termine'], true)) {
            $filtres['statut'] = '';
        }
        Flight::render('emprunts/liste', [
            'emprunts' => Emprunt::lister(Flight::db(), $filtres),
            'membres' => Utilisateur::listerMembres(Flight::db()),
            'filtres' => $filtres,
        ]);
    }

    public static function mesEmprunts()
    {
        $emprunts = Emprunt::lister(Flight::db(), ['membre_id' => idConnecte()]);
        Flight::render('emprunts/mes_emprunts', ['emprunts' => $emprunts]);
      
    }
    public static function formulaireNouveau(): void
    {
        $db = Flight::db();
        $membreId = isset($_GET['membre']) ? (int) $_GET['membre'] : 0;
        $livreId = isset($_GET['livre']) ? (int) $_GET['livre'] : 0;

        $membres = Utilisateur::listerMembres($db);
        $livres = Emprunt::livresDisponibles($db);

        $saisie = [
            'membre_id' => $membreId > 0 ? (string) $membreId : '',
            'livre_ids' => $livreId > 0 ? [$livreId] : [],
            'date_retour_prevue' => date('Y-m-d', strtotime('+' . DUREE_EMPRUNT_JOURS . ' days')),
        ];

        Flight::render('emprunts/nouveau', [
            'membres' => $membres,
            'livres' => $livres,
            'saisie' => $saisie,
            'erreurs' => [],
        ]);
    }

    public static function enregistrer(): void
    {
        csrfVerifier($_POST['csrf'] ?? null);
        $db = Flight::db();

        $saisie = [
            'membre_id' => trim((string) ($_POST['membre_id'] ?? '')),
            'livre_ids' => array_values(array_filter(array_map('intval', (array) ($_POST['livre_ids'] ?? [])), function ($id) {
                return $id > 0;
            })),
            'date_retour_prevue' => trim((string) ($_POST['date_retour_prevue'] ?? '')),
        ];

        $membres = Utilisateur::listerMembres($db);
        $erreurs = self::valider($saisie, $membres);
        $livres = Emprunt::livresDisponibles($db);

        if (empty($erreurs['livre_ids'])) {
            $idsDisponibles = array_map(function ($livre) {
                return (int) $livre['id'];
            }, $livres);
            foreach ($saisie['livre_ids'] as $livreId) {
                if (!in_array((int) $livreId, $idsDisponibles, true)) {
                    $erreurs['livre_ids'] = 'Un des livres sélectionnés n\'est plus disponible.';
                    break;
                }
            }
        }

        if (!empty($erreurs)) {
            Flight::render('emprunts/nouveau', [
                'membres' => $membres,
                'livres' => $livres,
                'saisie' => $saisie,
                'erreurs' => $erreurs,
            ]);
            return;
        }

        $membreId = (int) $saisie['membre_id'];
        $livreIds = $saisie['livre_ids'];
        $date = $saisie['date_retour_prevue'] . ' 23:59:59';

        try {
            $id = Emprunt::creer($db, $membreId, (int) idConnecte(), $livreIds, $date);
            flash('succes', 'Emprunt enregistré');
            Flight::redirect('/emprunts/' . $id);
        } catch (RuntimeException $e) {
            $livres = Emprunt::livresDisponibles($db);
            $erreurs['general'] = "Un des livres vient d\'être emprunté. Choisissez-en un autre.";
            // Garder seulement les livres encore disponibles cochés
            $idsDisponibles = array_map(function ($livre) {
                return (int) $livre['id'];
            }, $livres);
            $saisie['livre_ids'] = array_values(array_filter($livreIds, function ($id) use ($idsDisponibles) {
                return in_array((int) $id, $idsDisponibles, true);
            }));
            Flight::render('emprunts/nouveau', [
                'membres' => $membres,
                'livres' => $livres,
                'saisie' => $saisie,
                'erreurs' => $erreurs,
            ]);
        }
    }

    public static function detail(string $id): void
    {
        $db = Flight::db();
        $emprunt = Emprunt::trouver($db, (int) $id);
        if ($emprunt === null) {
            Flight::notFound();
            return;
        }

        $role = $_SESSION['role'] ?? '';
        $userId = (int) (idConnecte() ?? 0);
        if ($role === 'membre' && (int) $emprunt->utilisateur_id !== $userId) {
            Flight::notFound();
            return;
        }

        $lignes = Emprunt::lignes($db, (int) $emprunt->id);
        Flight::render('emprunts/fiche', [
            'emprunt' => $emprunt,
            'lignes' => $lignes,
        ]);
    }

    public static function retour(string $id, string $ligneId): void
    {
        csrfVerifier($_POST['csrf'] ?? null);
        $db = Flight::db();

        $emprunt = Emprunt::trouver($db, (int) $id);
        if ($emprunt === null) {
            Flight::notFound();
            return;
        }

        if (!Emprunt::ligneAppartient($db, (int) $ligneId, (int) $id)) {
            Flight::notFound();
            return;
        }

        Emprunt::retourner($db, (int) $ligneId);
        flash('succes', 'Livre marqué comme rendu');
        Flight::redirect('/emprunts/' . (int) $id);
    }

    private static function valider(array $saisie, array $membres): array
    {
        $erreurs = [];

        $membreId = (int) ($saisie['membre_id'] ?? 0);
        $membreTrouve = false;
        foreach ($membres as $membre) {
            if ((int) $membre['id'] === $membreId) {
                $membreTrouve = true;
                break;
            }
        }
        if ($membreId <= 0 || !$membreTrouve) {
            $erreurs['membre_id'] = 'Choisissez un membre valide.';
        }

        $livreIds = $saisie['livre_ids'] ?? [];
        if (empty($livreIds)) {
            $erreurs['livre_ids'] = 'Choisissez au moins un livre.';
        }

        $dateStr = $saisie['date_retour_prevue'] ?? '';
        $date = DateTime::createFromFormat('Y-m-d', $dateStr);
        $erreursDate = DateTime::getLastErrors();
        $dateValide = $date !== false && ($erreursDate === false || ($erreursDate['warning_count'] === 0 && $erreursDate['error_count'] === 0)) && $date->format('Y-m-d') === $dateStr;
        if (!$dateValide) {
            $erreurs['date_retour_prevue'] = 'La date de retour prévue est invalide.';
        } else {
            $aujourdhui = new DateTime('today');
            if ($date < $aujourdhui) {
                $erreurs['date_retour_prevue'] = 'La date de retour prévue ne peut pas être avant aujourd\'hui.';
            }
        }

        return $erreurs;
    }
}

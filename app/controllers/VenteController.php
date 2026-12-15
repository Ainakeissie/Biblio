<?php

class VenteController
{
    public static function formulaireNouvelle(): void
    {
        $db = Flight::db();
        $membreId = isset($_GET['membre']) ? (int) $_GET['membre'] : 0;
        $livreId = isset($_GET['livre']) ? (int) $_GET['livre'] : 0;

        $membres = Utilisateur::listerMembres($db);
        $livres = CommandeModel::livresAVendre($db);

        $saisie = [
            'membre_id' => $membreId > 0 ? (string) $membreId : '',
            'lignes' => [
                [
                    'livre_id' => $livreId > 0 ? (string) $livreId : '',
                    'quantite' => '1',
                ],
            ],
        ];

        Flight::render('ventes/nouvelle', [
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
            'lignes' => [],
        ];

        $livreIds = (array) ($_POST['livre_id'] ?? []);
        $quantites = (array) ($_POST['quantite'] ?? []);
        $nb = max(count($livreIds), count($quantites));
        for ($i = 0; $i < $nb; $i++) {
            $saisie['lignes'][] = [
                'livre_id' => trim((string) ($livreIds[$i] ?? '')),
                'quantite' => trim((string) ($quantites[$i] ?? '')),
            ];
        }
        if (empty($saisie['lignes'])) {
            $saisie['lignes'][] = ['livre_id' => '', 'quantite' => '1'];
        }

        $membres = Utilisateur::listerMembres($db);
        $livres = CommandeModel::livresAVendre($db);
        $erreurs = self::valider($saisie, $membres, $livres);

        if (!empty($erreurs)) {
            Flight::render('ventes/nouvelle', [
                'membres' => $membres,
                'livres' => $livres,
                'saisie' => $saisie,
                'erreurs' => $erreurs,
            ]);
            return;
        }

        $lignes = [];
        foreach ($saisie['lignes'] as $ligne) {
            $livreId = (int) $ligne['livre_id'];
            $quantite = (int) $ligne['quantite'];
            if ($livreId <= 0 || $quantite <= 0) {
                continue;
            }
            $lignes[] = ['livre_id' => $livreId, 'quantite' => $quantite];
        }

        try {
            $id = CommandeModel::creer($db, (int) $saisie['membre_id'], (int) idConnecte(), $lignes);
            flash('succes', 'Vente enregistrée');
            Flight::redirect('/ventes/' . $id);
        } catch (RuntimeException $e) {
            $livres = CommandeModel::livresAVendre($db);
            $erreurs['general'] = 'Un des livres n\'est plus disponible en quantité suffisante. Vérifiez les stocks.';
            Flight::render('ventes/nouvelle', [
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
        $vente = CommandeModel::trouver($db, (int) $id);
        if ($vente === null) {
            Flight::notFound();
            return;
        }

        $role = $_SESSION['role'] ?? '';
        if ($role === 'membre' && (int) $vente->utilisateur_id !== (int) idConnecte()) {
            Flight::notFound();
            return;
        }

        $lignes = CommandeModel::lignes($db, (int) $id);
        $historique = CommandeModel::historique($db, (int) $id);
        $statutsPossibles = CommandeModel::statutsPossibles($vente->statut ?? 'confirmee');

        Flight::render('ventes/fiche', [
            'vente' => $vente,
            'lignes' => $lignes,
            'historique' => $historique,
            'statutsPossibles' => $statutsPossibles,
        ]);
    }

    public static function changerStatut(string $id): void
    {
        csrfVerifier($_POST['csrf'] ?? null);

        if (!estGestionnaire()) {
            Flight::halt(403, 'Acces refuse');
        }

        $db = Flight::db();
        $vente = CommandeModel::trouver($db, (int) $id);
        if ($vente === null) {
            Flight::notFound();
            return;
        }

        $nouveauStatut = trim((string) ($_POST['statut'] ?? ''));
        try {
            CommandeModel::changerStatut($db, (int) $id, $nouveauStatut, (int) idConnecte());
            flash('succes', 'Statut de la vente mis à jour.');
        } catch (RuntimeException $e) {
            flash('erreur', $e->getMessage());
        }

        Flight::redirect('/ventes/' . (int) $id);
    }

    private static function valider(array $saisie, array $membres, array $livres): array
    {
        $erreurs = [];

        $membreId = (int) ($saisie['membre_id'] ?? 0);
        $idsMembres = array_map(function ($m) { return (int) $m['id']; }, $membres);
        if ($membreId <= 0 || !in_array($membreId, $idsMembres, true)) {
            $erreurs['membre_id'] = 'Choisissez un membre.';
        }

        $livresParId = [];
        foreach ($livres as $livre) {
            $livresParId[(int) $livre['id']] = $livre;
        }

        $lignesValides = [];
        $vu = [];
        foreach ($saisie['lignes'] as $index => $ligne) {
            $livreId = (int) ($ligne['livre_id'] ?? 0);
            $quantite = (int) ($ligne['quantite'] ?? 0);
            if ($livreId <= 0 && ($ligne['quantite'] === '' || $quantite <= 0)) {
                continue; // ligne vide ignorée
            }
            if ($livreId <= 0 || !isset($livresParId[$livreId])) {
                $erreurs['lignes'] = 'Choisissez un livre à vendre valide pour chaque ligne.';
                continue;
            }
            if (isset($vu[$livreId])) {
                $erreurs['lignes'] = 'Le même livre ne peut pas apparaître deux fois.';
                continue;
            }
            $vu[$livreId] = true;
            $stock = (int) $livresParId[$livreId]['stock_vente'];
            if ($quantite < 1 || $quantite > $stock) {
                $erreurs['lignes'] = 'Quantité invalide pour « ' . $livresParId[$livreId]['titre'] . ' » (stock : ' . $stock . ').';
                continue;
            }
            $lignesValides[] = $ligne;
        }

        if (empty($lignesValides) && empty($erreurs['lignes'])) {
            $erreurs['lignes'] = 'Ajoutez au moins une ligne de vente.';
        }

        return $erreurs;
    }
}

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
            $livreId = $livreIds[$i] ?? '';
            $quantite = $quantites[$i] ?? '';
            $saisie['lignes'][] = [
                'livre_id' => is_scalar($livreId) ? trim((string) $livreId) : '',
                'quantite' => is_scalar($quantite) ? trim((string) $quantite) : '',
            ];
        }
        if (empty($saisie['lignes'])) {
            $saisie['lignes'][] = ['livre_id' => '', 'quantite' => '1'];
        }

        $membres = Utilisateur::listerMembres($db);
        $livres = CommandeModel::livresAVendre($db);
        $lignesAValider = [];
        foreach ($saisie['lignes'] as $ligne) {
            // Une ligne sans livre est une ligne de formulaire laissée vide.
            if ($ligne['livre_id'] === '') {
                continue;
            }
            $lignesAValider[] = $ligne;
        }
        $erreursModele = CommandeModel::valider($db, [
            'utilisateur_id' => $saisie['membre_id'],
            'lignes' => $lignesAValider,
        ], true);
        $erreurs = [];
        foreach ($erreursModele as $champ => $message) {
            if ($champ === 'utilisateur_id') {
                $erreurs['membre_id'] = $message === 'membre introuvable'
                    ? 'Choisissez un membre valide.'
                    : 'Choisissez un membre.';
            } else {
                $erreurs[$champ] = $message;
            }
        }

        if (!empty($erreurs)) {
            Flight::render('ventes/nouvelle', [
                'membres' => $membres,
                'livres' => $livres,
                'saisie' => $saisie,
                'erreurs' => $erreurs,
            ]);
            return;
        }

        $lignes = $lignesAValider;
        foreach ($lignes as &$ligne) {
            $ligne['livre_id'] = (int) $ligne['livre_id'];
            $ligne['quantite'] = (int) $ligne['quantite'];
        }
        unset($ligne);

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

}

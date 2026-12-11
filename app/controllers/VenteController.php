<?php

class VenteController
{
    public static function formulaireNouvelle(): void
    {
        $db = Flight::db();
        $membreId = isset($_GET['membre']) ? (int) $_GET['membre'] : 0;
        $livreId = isset($_GET['livre']) ? (int) $_GET['livre'] : 0;

        $membres = Utilisateur::listerMembres($db);
        $livres = Vente::livresAVendre($db);

        $saisie = [
            'membre_id' => $membreId > 0 ? (string) $membreId : '',
            'quantites' => [],
        ];
        if ($livreId > 0) {
            $saisie['quantites'][$livreId] = 1;
        }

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
            'quantites' => [],
        ];

        $erreurs = [];
        $quantitesBrutes = $_POST['quantites'] ?? [];
        if (!is_array($quantitesBrutes)) {
            $quantitesBrutes = [];
        }

        foreach ($quantitesBrutes as $livreIdBrut => $quantiteBrute) {
            if (!is_int($livreIdBrut) && !(is_string($livreIdBrut) && ctype_digit((string) $livreIdBrut))) {
                continue;
            }
            $livreId = (int) $livreIdBrut;
            if ($livreId <= 0) {
                continue;
            }

            $valeur = trim((string) $quantiteBrute);
            if ($valeur === '' || $valeur === '0') {
                continue; // ignorer 0 / vide
            }
            if (!ctype_digit($valeur) || (int) $valeur < 1) {
                // texte ou nombre négatif / invalide
                $erreurs['lignes'] = 'Les quantités doivent être des nombres entiers positifs.';
                $saisie['quantites'][$livreId] = $valeur;
                continue;
            }
            $saisie['quantites'][$livreId] = (int) $valeur;
        }

        $membres = Utilisateur::listerMembres($db);
        $erreurs = array_merge(self::valider($saisie, $membres), $erreurs);

        if (!empty($erreurs)) {
            $livres = Vente::livresAVendre($db);
            Flight::render('ventes/nouvelle', [
                'membres' => $membres,
                'livres' => $livres,
                'saisie' => $saisie,
                'erreurs' => $erreurs,
            ]);
            return;
        }

        $lignes = [];
        foreach ($saisie['quantites'] as $livreId => $quantite) {
            $lignes[] = ['livre_id' => (int) $livreId, 'quantite' => (int) $quantite];
        }

        try {
            $id = Vente::creer($db, (int) $saisie['membre_id'], (int) idConnecte(), $lignes);
            flash('succes', 'Vente enregistrée');
            Flight::redirect('/ventes/' . $id);
        } catch (RuntimeException $e) {
            $livres = Vente::livresAVendre($db);
            $erreurs['general'] = "La vente est refusée : un livre n'est plus à vendre ou son stock est insuffisant.";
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
        $vente = Vente::trouver($db, (int) $id);
        if ($vente === null) {
            Flight::notFound();
            return;
        }

        if (isset($_SESSION['role']) && $_SESSION['role'] === 'membre' && (int) $vente->utilisateur_id !== (int) idConnecte()) {
            Flight::notFound();
            return;
        }

        $lignes = Vente::lignes($db, (int) $id);
        Flight::render('ventes/fiche', [
            'vente' => $vente,
            'lignes' => $lignes,
        ]);
    }

    /**
     * @param array{membre_id:string, quantites:array<int,int|string>} $saisie
     * @param array<int, array{id:mixed, nom?:string, email?:string}> $membres
     * @return array<string,string>
     */
    private static function valider(array $saisie, array $membres): array
    {
        $erreurs = [];

        $membreId = $saisie['membre_id'] ?? '';
        if ($membreId === '' || !ctype_digit((string) $membreId)) {
            $erreurs['membre_id'] = 'Choisissez un membre.';
        } else {
            $trouve = false;
            foreach ($membres as $membre) {
                if ((int) ($membre['id'] ?? 0) === (int) $membreId) {
                    $trouve = true;
                    break;
                }
            }
            if (!$trouve) {
                $erreurs['membre_id'] = 'Choisissez un membre valide.';
            }
        }

        if (empty($saisie['quantites'])) {
            $erreurs['lignes'] = 'Choisissez au moins un livre';
        }

        return $erreurs;
    }
}

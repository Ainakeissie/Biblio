<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vente n°<?= e((string) ($vente->id ?? '')) ?></title>
</head>
<body>
    <?php
    $vente = $vente ?? null;
    $lignes = $lignes ?? [];
    $estGestionnaire = isset($_SESSION['role']) && ($_SESSION['role'] === 'gestionnaire' || $_SESSION['role'] === 'admin');
    $lienRetour = $estGestionnaire ? '/ventes' : '/mes-achats';
    ?>

    <?php if (!empty($_SESSION['flash'])) { ?>
        <p><?= e($_SESSION['flash']['message'] ?? '') ?></p>
        <?php unset($_SESSION['flash']); ?>
    <?php } ?>

    <h1>Vente n°<?= e((string) $vente->id) ?></h1>

    <p><strong>Membre :</strong> <?= e((string) ($vente->membre_nom ?? '')) ?></p>
    <p><strong>Date :</strong> <?= e(formatDate($vente->date_vente ?? null)) ?></p>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Sous-total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lignes as $ligne) { ?>
                <tr>
                    <td>
                        <a href="/livres/<?= e((string) ($ligne['livre_id'] ?? '')) ?>">
                            <?= e((string) ($ligne['titre'] ?? '')) ?>
                        </a>
                    </td>
                    <td><?= e((string) ($ligne['auteur'] ?? '')) ?></td>
                    <td><?= e((string) ($ligne['quantite'] ?? 0)) ?></td>
                    <td><?= e(formatPrix(isset($ligne['prix_unitaire']) ? (int) $ligne['prix_unitaire'] : null)) ?></td>
                    <td><?= e(formatPrix(isset($ligne['sous_total']) ? (int) $ligne['sous_total'] : null)) ?></td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" style="text-align:right;">Total</th>
                <th><?= e(formatPrix(isset($vente->total) ? (int) $vente->total : null)) ?></th>
            </tr>
        </tfoot>
    </table>

    <p><a href="<?= e($lienRetour) ?>">Retour à la liste</a></p>
</body>
</html>

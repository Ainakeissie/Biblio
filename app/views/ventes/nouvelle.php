<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle vente</title>
</head>
<body>
    <?php
    $erreurs = $erreurs ?? [];
    $saisie = $saisie ?? ['membre_id' => '', 'quantites' => []];
    $membres = $membres ?? [];
    $livres = $livres ?? [];
    $quantites = $saisie['quantites'] ?? [];
    ?>
    <h1>Nouvelle vente</h1>

    <?php if (!empty($erreurs['general'])) { ?>
        <p style="color:red;"><?= e($erreurs['general']) ?></p>
    <?php } ?>

    <form method="post" action="/ventes" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
        <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">

        <div>
            <label for="membre_id">Membre</label><br>
            <select name="membre_id" id="membre_id">
                <option value="">-- Choisir un membre --</option>
                <?php foreach ($membres as $membre) { ?>
                    <?php $idMembre = (int) ($membre['id'] ?? 0); ?>
                    <option value="<?= $idMembre ?>" <?= ((string) $idMembre === (string) ($saisie['membre_id'] ?? '')) ? 'selected' : '' ?>>
                        <?= e((string) ($membre['nom'] ?? '') . ' (' . (string) ($membre['email'] ?? '') . ')') ?>
                    </option>
                <?php } ?>
            </select>
            <?php if (!empty($erreurs['membre_id'])) { ?>
                <p style="color:red;"><?= e($erreurs['membre_id']) ?></p>
            <?php } ?>
        </div>

        <div>
            <h2>Livres à vendre</h2>
            <?php if (empty($livres)) { ?>
                <p>Aucun livre à vendre pour le moment</p>
            <?php } else { ?>
                <table border="1" cellpadding="5" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Prix</th>
                            <th>Stock disponible</th>
                            <th>Quantité</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($livres as $livre) { ?>
                            <?php
                            $idLivre = (int) ($livre['id'] ?? 0);
                            $stock = (int) ($livre['stock_vente'] ?? 0);
                            $valeurQuantite = $quantites[$idLivre] ?? 0;
                            ?>
                            <tr>
                                <td><?= e((string) ($livre['titre'] ?? '')) ?></td>
                                <td><?= e((string) ($livre['auteur'] ?? '')) ?></td>
                                <td><?= e(formatPrix(isset($livre['prix']) ? (int) $livre['prix'] : null)) ?></td>
                                <td><?= e((string) $stock) ?></td>
                                <td>
                                    <input
                                        type="number"
                                        name="quantites[<?= $idLivre ?>]"
                                        min="0"
                                        max="<?= $stock ?>"
                                        value="<?= e((string) $valeurQuantite) ?>"
                                    >
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>
            <?php if (!empty($erreurs['lignes'])) { ?>
                <p style="color:red;"><?= e($erreurs['lignes']) ?></p>
            <?php } ?>
        </div>

        <p>
            <button type="submit">Enregistrer la vente</button>
            <a href="/ventes">Annuler</a>
        </p>
    </form>
</body>
</html>

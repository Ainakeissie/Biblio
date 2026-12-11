<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvel emprunt</title>
</head>
<body>
    <?php
    $erreurs = $erreurs ?? [];
    $saisie = $saisie ?? [];
    $membres = $membres ?? [];
    $livres = $livres ?? [];
    $livreIdsSelectionnes = array_map('intval', $saisie['livre_ids'] ?? []);
    ?>
    <h1>Nouvel emprunt</h1>

    <?php if (!empty($erreurs['general'])) { ?>
        <p style="color:red;"><?= e($erreurs['general']) ?></p>
    <?php } ?>

    <form method="post" action="/emprunts" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
        <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">

        <div>
            <label for="membre_id">Membre</label><br>
            <select name="membre_id" id="membre_id">
                <option value="">-- Choisir un membre --</option>
                <?php foreach ($membres as $membre) { ?>
                    <?php $idMembre = (int) ($membre['id'] ?? 0); ?>
                    <option value="<?= $idMembre ?>" <?= ((string) $idMembre === (string) ($saisie['membre_id'] ?? '')) ? 'selected' : '' ?>>
                        <?= e(($membre['nom'] ?? '') . ' (' . ($membre['email'] ?? '') . ')') ?>
                    </option>
                <?php } ?>
            </select>
            <?php if (!empty($erreurs['membre_id'])) { ?>
                <p style="color:red;"><?= e($erreurs['membre_id']) ?></p>
            <?php } ?>
        </div>

        <div>
            <p>Livres disponibles</p>
            <?php if (empty($livres)) { ?>
                <p>Aucun livre disponible.</p>
            <?php } else { ?>
                <?php foreach ($livres as $livre) { ?>
                    <?php $idLivre = (int) ($livre['id'] ?? 0); ?>
                    <label>
                        <input
                            type="checkbox"
                            name="livre_ids[]"
                            value="<?= $idLivre ?>"
                            <?= in_array($idLivre, $livreIdsSelectionnes, true) ? 'checked' : '' ?>
                        >
                        <?= e(($livre['titre'] ?? '') . ' — ' . ($livre['auteur'] ?? '')) ?>
                    </label><br>
                <?php } ?>
            <?php } ?>
            <?php if (!empty($erreurs['livre_ids'])) { ?>
                <p style="color:red;"><?= e($erreurs['livre_ids']) ?></p>
            <?php } ?>
        </div>

        <div>
            <label for="date_retour_prevue">Date de retour prévue</label><br>
            <input type="date" name="date_retour_prevue" id="date_retour_prevue" value="<?= e((string) ($saisie['date_retour_prevue'] ?? '')) ?>">
            <?php if (!empty($erreurs['date_retour_prevue'])) { ?>
                <p style="color:red;"><?= e($erreurs['date_retour_prevue']) ?></p>
            <?php } ?>
        </div>

        <p>
            <button type="submit">Enregistrer l'emprunt</button>
            <a href="/emprunts">Annuler</a>
        </p>
    </form>
</body>
</html>

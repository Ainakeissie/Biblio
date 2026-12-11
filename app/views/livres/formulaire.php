<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titrePage) ?></title>
</head>
<body>
    <?php if (!empty($_SESSION['flash'])) { ?>
        <p><?= htmlspecialchars($_SESSION['flash']['message']) ?></p>
        <?php unset($_SESSION['flash']); ?>
    <?php } ?>
    <h1><?= htmlspecialchars($titrePage) ?></h1>

    <form method="post" action="<?= htmlspecialchars($action) ?>" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'] ?? '') ?>">

        <div>
            <label>Titre</label><br>
            <input type="text" name="titre" value="<?= htmlspecialchars($donnees['titre'] ?? '') ?>">
            <?php if (!empty($erreurs['titre'])) { ?>
                <p><?= htmlspecialchars($erreurs['titre']) ?></p>
            <?php } ?>
        </div>

        <div>
            <label>Auteur</label><br>
            <input type="text" name="auteur" value="<?= htmlspecialchars($donnees['auteur'] ?? '') ?>">
            <?php if (!empty($erreurs['auteur'])) { ?>
                <p><?= htmlspecialchars($erreurs['auteur']) ?></p>
            <?php } ?>
        </div>

        <div>
            <label>Categorie</label><br>
            <select name="categorie_id">
                <option value="">Aucune categorie</option>
                <?php foreach (($categories ?? []) as $categorie) { ?>
                    <option value="<?= htmlspecialchars((string) $categorie['id']) ?>" <?= (string) ($donnees['categorie_id'] ?? '') === (string) $categorie['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($categorie['nom']) ?>
                    </option>
                <?php } ?>
            </select>
            <?php if (!empty($erreurs['categorie_id'])) { ?>
                <p><?= htmlspecialchars($erreurs['categorie_id']) ?></p>
            <?php } ?>
        </div>

        <div>
            <label>ISBN</label><br>
            <input type="text" name="isbn" value="<?= htmlspecialchars($donnees['isbn'] ?? '') ?>">
            <?php if (!empty($erreurs['isbn'])) { ?>
                <p><?= htmlspecialchars($erreurs['isbn']) ?></p>
            <?php } ?>
        </div>

        <div>
            <label>Annee</label><br>
            <input type="text" name="annee" value="<?= htmlspecialchars((string) ($donnees['annee'] ?? '')) ?>">
            <?php if (!empty($erreurs['annee'])) { ?>
                <p><?= htmlspecialchars($erreurs['annee']) ?></p>
            <?php } ?>
        </div>

        <div>
            <label>Description</label><br>
            <textarea name="description"><?= htmlspecialchars($donnees['description'] ?? '') ?></textarea>
            <?php if (!empty($erreurs['description'])) { ?>
                <p><?= htmlspecialchars($erreurs['description']) ?></p>
            <?php } ?>
        </div>

        <button type="submit">Enregistrer</button>
        <a href="/livres">Annuler</a>
    </form>
</body>
</html>

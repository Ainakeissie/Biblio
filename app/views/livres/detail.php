<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($livre->titre) ?></title>
</head>
<body>
    <?php if (!empty($_SESSION['flash'])) { ?>
        <p><?= htmlspecialchars($_SESSION['flash']['message']) ?></p>
        <?php unset($_SESSION['flash']); ?>
    <?php } ?>
    <h1><?= htmlspecialchars($livre->titre) ?></h1>

    <p><strong>Auteur :</strong> <?= htmlspecialchars($livre->auteur) ?></p>
    <p><strong>Categorie :</strong> <?= htmlspecialchars($livre->categorie ?? '') ?></p>
    <p><strong>ISBN :</strong> <?= htmlspecialchars($livre->isbn ?? '') ?></p>
    <p><strong>Annee :</strong> <?= htmlspecialchars((string) ($livre->annee ?? '')) ?></p>
    <p><strong>Description :</strong> <?= htmlspecialchars($livre->description ?? '') ?></p>

    <p><a href="<?= htmlspecialchars($retour ?? '/livres') ?>">Retour a la liste</a></p>

    <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'gestionnaire' || $_SESSION['role'] === 'admin')) { ?>
        <p><a href="/livres/<?= htmlspecialchars((string) $livre->id) ?>/modifier">Modifier</a></p>
        <form method="post" action="/livres/<?= htmlspecialchars((string) $livre->id) ?>/archiver" onsubmit="if(!confirm('Archiver ce livre ?')) return false; var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'] ?? '') ?>">
            <button type="submit">Archiver</button>
        </form>
    <?php } ?>
</body>
</html>

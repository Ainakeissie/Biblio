<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Corbeille</title>
</head>
<body>
    <h1>Corbeille</h1>

    <?php if (!empty($_SESSION['flash'])) { ?>
        <p><?= htmlspecialchars($_SESSION['flash']['message']) ?></p>
        <?php unset($_SESSION['flash']); ?>
    <?php } ?>

    <p><a href="/livres">Retour aux livres</a></p>

    <?php if (empty($livres)) { ?>
        <p>Aucun livre archive</p>
    <?php } else { ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livres as $livre) { ?>
                    <tr>
                        <td><?= htmlspecialchars($livre->titre) ?></td>
                        <td><?= htmlspecialchars($livre->auteur) ?></td>
                        <td>
                            <form method="post" action="/livres/<?= htmlspecialchars((string) $livre->id) ?>/restaurer" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'] ?? '') ?>">
                                <button type="submit">Restaurer</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</body>
</html>

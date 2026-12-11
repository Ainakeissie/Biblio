<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Emprunts</title>
</head>
<body>
    <h1>Emprunts</h1>

    <form method="get" action="/emprunts">
        <select name="membre_id">
            <option value="">Tous les membres</option>
            <?php foreach (($membres ?? []) as $membre) { ?>
                <option value="<?= htmlspecialchars((string) $membre['id']) ?>" <?= (string) ($filtres['membre_id'] ?? '') === (string) $membre['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($membre['nom']) ?>
                </option>
            <?php } ?>
        </select>
        <?php $statuts = ['en_cours' => 'En cours', 'en_retard' => 'En retard', 'termine' => 'Terminé']; ?>
        <select name="statut">
            <option value="">Tous les statuts</option>
            <?php foreach ($statuts as $valeur => $libelle) { ?>
                <option value="<?= htmlspecialchars($valeur) ?>" <?= ($filtres['statut'] ?? '') === $valeur ? 'selected' : '' ?>>
                    <?= htmlspecialchars($libelle) ?>
                </option>
            <?php } ?>
        </select>
        <button type="submit">Filtrer</button>
    </form>

    <?php if (empty($emprunts)) { ?>
        <p>Aucun emprunt trouvé</p>
    <?php } else { ?>
        <table border="1">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Membre</th>
                    <th>Date d'emprunt</th>
                    <th>Retour prévue</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($emprunts as $emprunt) { ?>
                    <tr>
                        <td><a href="/emprunts/<?= htmlspecialchars((string) $emprunt->id) ?>"><?= htmlspecialchars((string) $emprunt->id) ?></a></td>
                        <td><?= htmlspecialchars((string) ($emprunt->nom_membre ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) $emprunt->date_emprunt) ?></td>
                        <td><?= htmlspecialchars((string) $emprunt->date_retour_prevue) ?></td>
                        <td><?= htmlspecialchars($statuts[$emprunt->statut] ?? (string) $emprunt->statut) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes emprunts</title>
</head>
<body>
    <h1>Mes emprunts</h1>

    <?php if (empty($emprunts)) { ?>
        <p>Aucun emprunt trouvé</p>
    <?php } else { ?>
        <?php $statuts = ['en_cours' => 'En cours', 'en_retard' => 'En retard', 'termine' => 'Terminé']; ?>
        <table border="1">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Date d'emprunt</th>
                    <th>Retour prévue</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($emprunts as $emprunt) { ?>
                    <tr>
                        <td><a href="/emprunts/<?= htmlspecialchars((string) $emprunt->id) ?>"><?= htmlspecialchars((string) $emprunt->id) ?></a></td>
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

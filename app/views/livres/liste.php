<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Livres</title>
</head>
<body>
    <h1>Livres</h1>

    <?php if (empty($livres)) : ?>
        <p>Aucun livre trouvé</p>
    <?php else : ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Catégorie</th>
                    <th>Année</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livres as $livre) : ?>
                    <tr>
                        <td><?=$livre->titre ?></td>
                        <td><?=$livre->auteur ?></td>
                        <td><?=$livre->categorie ?? '' ?></td>
                        <td><?=(string) ($livre->annee ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>

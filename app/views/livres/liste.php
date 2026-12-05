<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Livres</title>
</head>
<body>
    <h1>Livres</h1>

    <form method="get" action="/livres">
        <input type="text" name="recherche" placeholder="Titre ou auteur" value="<?=$filtres['recherche'] ?? '' ?>">
        <select name="categorie">
            <option value="">Toutes les catégories</option>
            <?php foreach (($categories ?? []) as $cat) : ?>
                <option value="<?=$cat ?>" <?= (($filtres['categorie'] ?? '') === $cat) ? 'selected' : '' ?>>
                    <?=$cat ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Rechercher</button>
    </form>

    <?php if (empty($livres)) : ?>
        <p>Aucun livre trouvé</p>
    <?php else : ?>
        <?php
        function lienTri($colonne, $tri, $sens, $filtres)
        {
            $nouveauSens = ($tri === $colonne && $sens === 'asc') ? 'desc' : 'asc';
            $params = [
                'recherche' => $filtres['recherche'] ?? '',
                'categorie' => $filtres['categorie'] ?? '',
                'tri' => $colonne,
                'sens' => $nouveauSens,
                'page' => 1,
            ];
            return '/livres?' . http_build_query($params);
        }
        ?>
        <table border="1">
            <thead>
                <tr>
                    <th><a href="<?= lienTri('titre', $tri, $sens, $filtres)?>">Titre</a></th>
                    <th><a href="<?= lienTri('auteur', $tri, $sens, $filtres)?>">Auteur</a></th>
                    <th><a href="<?= lienTri('categorie', $tri, $sens, $filtres)?>">Catégorie</a></th>
                    <th><a href="<?= lienTri('annee', $tri, $sens, $filtres)?>">Année</a></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livres as $livre) : ?>
                    <tr>
                        <td><?= $livre->titre?></td>
                        <td><?= $livre->auteur?></td>
                        <td><?= $livre->categorie ?? ''?></td>
                        <td><?= (string) ($livre->annee ?? '')?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>

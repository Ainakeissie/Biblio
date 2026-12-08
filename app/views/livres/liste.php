<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Livres</title>
</head>
<body>
    <?php if (!empty($_SESSION['flash'])) { ?>
        <p><?= htmlspecialchars($_SESSION['flash']['message']) ?></p>
        <?php unset($_SESSION['flash']); ?>
    <?php } ?>
    <h1>Livres</h1>

    <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'gestionnaire' || $_SESSION['role'] === 'admin')) { ?>
        <p><a href="/livres/ajouter">Ajouter un livre</a></p>
        <p><a href="/livres/corbeille">Corbeille</a></p>
    <?php } ?>

    <form method="get" action="/livres">
        <input type="text" name="recherche" placeholder="Titre ou auteur" value="<?= htmlspecialchars($filtres['recherche'] ?? '') ?>">
        <select name="categorie_id">
            <option value="">Toutes les categories</option>
            <?php foreach (($categories ?? []) as $categorie) { ?>
                <option value="<?= htmlspecialchars((string) $categorie['id']) ?>" <?= (string) ($filtres['categorie_id'] ?? '') === (string) $categorie['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($categorie['nom']) ?>
                </option>
            <?php } ?>
        </select>
        <button type="submit">Rechercher</button>
    </form>

    <?php if (empty($livres)) { ?>
        <p>Aucun livre trouvé</p>
    <?php } else { ?>
        <?php
        function lienTri($colonne, $tri, $sens, $filtres, $page)
        {
            $nouveauSens = ($tri === $colonne && $sens === 'asc') ? 'desc' : 'asc';
            $params = [
                'recherche' => $filtres['recherche'] ?? '',
                'categorie_id' => $filtres['categorie_id'] ?? '',
                'tri' => $colonne,
                'sens' => $nouveauSens,
                'page' => 1,
            ];
            return '/livres?' . http_build_query($params);
        }
        function lienPage($page, $tri, $sens, $filtres)
        {
            $params = [
                'recherche' => $filtres['recherche'] ?? '',
                'categorie_id' => $filtres['categorie_id'] ?? '',
                'tri' => $tri,
                'sens' => $sens,
                'page' => $page,
            ];
            return '/livres?' . http_build_query($params);
        }
        ?>
        <table border="1">
            <thead>
                <tr>
                    <th><a href="<?= htmlspecialchars(lienTri('titre', $tri, $sens, $filtres, $page)) ?>">Titre</a></th>
                    <th><a href="<?= htmlspecialchars(lienTri('auteur', $tri, $sens, $filtres, $page)) ?>">Auteur</a></th>
                    <th><a href="<?= htmlspecialchars(lienTri('categorie_nom', $tri, $sens, $filtres, $page)) ?>">Categorie</a></th>
                    <th><a href="<?= htmlspecialchars(lienTri('annee', $tri, $sens, $filtres, $page)) ?>">Annee</a></th>
                    <th>Disponibilité</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livres as $livre) { ?>
                    <tr>
                        <td><a href="/livres/<?= htmlspecialchars((string) $livre->id) ?>?<?= htmlspecialchars(http_build_query(['recherche' => $filtres['recherche'] ?? '', 'categorie_id' => $filtres['categorie_id'] ?? '', 'tri' => $tri, 'sens' => $sens, 'page' => $page])) ?>"><?= htmlspecialchars($livre->titre) ?></a></td>
                        <td><?= htmlspecialchars($livre->auteur) ?></td>
                        <td><?= htmlspecialchars($livre->categorie_nom ?? '') ?></td>
                        <td><?= htmlspecialchars((string) ($livre->annee ?? '')) ?></td>
                        <td><?= !empty($livre->emprunte) ? 'Emprunté' : 'Disponible' ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <p>
            <?php if ($page > 1) { ?>
                <a href="<?= htmlspecialchars(lienPage($page - 1, $tri, $sens, $filtres)) ?>">Precedent</a>
            <?php } ?>
            Page <?= htmlspecialchars((string) $page) ?> / <?= htmlspecialchars((string) $nbPages) ?>
            <?php if ($page < $nbPages) { ?>
                <a href="<?= htmlspecialchars(lienPage($page + 1, $tri, $sens, $filtres)) ?>">Suivant</a>
            <?php } ?>
        </p>
    <?php } ?>
</body>
</html>

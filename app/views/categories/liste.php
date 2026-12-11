<h2>Categories</h2>

<form method="post" action="/categories">
    <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">
    <label for="nom">Nom</label>
    <input id="nom" type="text" name="nom" value="<?= e($nom ?? '') ?>" required>
    <button type="submit">Ajouter</button>
    <?php if (!empty($erreur)) { ?>
        <p><?= e($erreur) ?></p>
    <?php } ?>
</form>

<?php if (empty($categories)) { ?>
    <p>Aucune categorie</p>
<?php } else { ?>
    <table border="1">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Livres actifs</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $categorie) { ?>
                <tr>
                    <td><?= e($categorie->nom) ?></td>
                    <td><?= e((string) $categorie->nb_livres) ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php } ?>

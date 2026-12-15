<?php
$livres = $livres ?? [];
$categories = $categories ?? [];
$filtres = $filtres ?? [];
$tri = $tri ?? 'titre';
$sens = $sens ?? 'asc';
$page = (int) ($page ?? 1);
$nbPages = (int) ($nbPages ?? 1);
$pageCourante = 'livres';
$titre = 'Catalogue des livres — Biblio';
include __DIR__ . '/../partials/public_header.php';

function lienTri(string $colonne, string $tri, string $sens, array $filtres): string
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
            </div>

            <form method="get" action="/livres" class="biblio-toolbar">
                <div class="biblio-toolbar-grow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input
                        type="text"
                        name="recherche"
                        placeholder="Rechercher par titre ou auteur…"
                        value="<?= e($filtres['recherche'] ?? '') ?>"
                        aria-label="Rechercher par titre ou auteur"
                        class="biblio-input"
                    >
                </div>

                <select name="categorie" aria-label="Filtrer par catégorie" class="biblio-select">
                    <option value="">Toutes les catégories</option>
                    <?php foreach ($categories as $cat) { ?>
                        <?php $nomCat = is_array($cat) ? (string) ($cat['nom'] ?? '') : (string) $cat; ?>
                        <?php if ($nomCat === '') { continue; } ?>
                        <option value="<?= e($nomCat) ?>" <?= (($filtres['categorie'] ?? '') === $nomCat) ? 'selected' : '' ?>>
                            <?= e($nomCat) ?>
                        </option>
                    <?php } ?>
                </select>

                <button type="submit" class="biblio-btn-primary">Rechercher</button>
                <?php if (!empty($filtres['recherche']) || !empty($filtres['categorie'])) { ?>
                    <a href="/livres" class="biblio-btn-secondary">Réinitialiser</a>
                <?php } ?>
            </form>

            <?php if (empty($livres)) { ?>
                <div class="empty-shelf">
                    Aucun livre trouvé pour ces critères.
                </div>
            <?php } else { ?>
                <div class="biblio-sort-bar">
                    <div class="biblio-sort-links">
                        <span>Trier par :</span>
                        <?php foreach ($colonnesTri as $col => $libelle) { ?>
                            <?php $estActif = ($tri === $col); ?>
                            <a href="<?= e(lienTri($col, $tri, $sens, $filtres)) ?>" class="biblio-sort-link<?= $estActif ? ' is-active' : '' ?>">
                                <?= e($libelle) ?>
                                <?php if ($estActif) { ?>
                                    <span aria-hidden="true"><?= $sens === 'desc' ? '↓' : '↑' ?></span>
                                <?php } ?>
                            </a>
                        <?php } ?>
                    </div>
                    <span>Page <?= $page ?> sur <?= $nbPages ?></span>
                </div>

                <div class="books-grid">
                    <?php foreach ($livres as $livre) { ?>
                        <?php
                        $catLivre = $livre->categorie ?? 'Général';
                        $lienFiche = '/livres/' . (int) $livre->id . ($queryDetail !== '' ? '?' . $queryDetail : '');
                        ?>
                        <article class="book-card">
                            <div class="book-cover-stage">
                                <div class="book-3d cover-theme-<?= ((int) $livre->id) % 8 ?>">
                                    <div class="book-3d-front">
                                        <span class="book-cover-cat"><?= e($catLivre) ?></span>
                                        <span class="book-cover-title"><?= e($livre->titre) ?></span>
                                        <span class="book-cover-author"><?= e($livre->auteur) ?></span>
                                    </div>
                                    <div class="book-3d-pages" aria-hidden="true"></div>
                                </div>
                            </div>
                            <div class="book-meta-accent">
                                <?= e($catLivre) ?><?= $livre->annee !== null ? ' • ' . (int) $livre->annee : '' ?>
                            </div>
                            <h2 class="book-card-title">
                                <a href="<?= e($lienFiche) ?>"><?= e($livre->titre) ?></a>
                            </h2>
                            <p class="book-card-author"><?= e($livre->auteur) ?></p>
                            <div class="book-card-actions">
                                <a href="<?= e($lienFiche) ?>" class="btn-details">Détails</a>
                                <a href="<?= e($lienFiche) ?>" class="btn-quick" title="Consulter la fiche" aria-label="Consulter la fiche">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                </a>
                            </div>
                        </article>
                    <?php } ?>
                </div>

                <nav class="biblio-pagination" aria-label="Pagination du catalogue">
                    <?php if ($page > 1) { ?>
                        <a href="<?= e(lienPage($page - 1, $tri, $sens, $filtres)) ?>" class="biblio-btn-secondary biblio-btn-sm">← Précédent</a>
                    <?php } ?>
                    <span class="biblio-page-info">Page <?= $page ?> / <?= $nbPages ?></span>
                    <?php if ($page < $nbPages) { ?>
                        <a href="<?= e(lienPage($page + 1, $tri, $sens, $filtres)) ?>" class="biblio-btn-secondary biblio-btn-sm">Suivant →</a>
                    <?php } ?>
                </nav>
            <?php } ?>
        </div>
    </main>

<?php include __DIR__ . '/../partials/public_footer.php'; ?>
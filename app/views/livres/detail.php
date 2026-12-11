<?php
$pageCourante = 'livres';
$titre = ($livre->titre ?? 'Détail du livre') . ' — Biblio';
$categorieLivre = $livre->categorie ?? 'Général';
include __DIR__ . '/../partials/public_header.php';
?>

    <main class="page-section">
        <div class="container">
            <a href="<?= e($retour ?? '/livres') ?>" class="back-link">← Retour à la liste</a>

            <article class="book-detail-card">
                <div class="book-detail-stage">
                    <div class="book-3d book-3d-lg cover-theme-<?= ((int) $livre->id) % 8 ?>">
                        <div class="book-3d-front">
                            <span class="book-cover-cat"><?= e($categorieLivre) ?></span>
                            <span class="book-cover-title"><?= e($livre->titre) ?></span>
                            <span class="book-cover-author"><?= e($livre->auteur) ?></span>
                        </div>
                        <div class="book-3d-pages" aria-hidden="true"></div>
                    </div>
                </div>

                <div class="book-detail-info">
                    <div>
                        <span class="biblio-pill is-accent"><?= e($categorieLivre) ?></span>
                        <h1 class="book-detail-title"><?= e($livre->titre) ?></h1>
                        <p class="book-detail-author">Par <?= e($livre->auteur) ?></p>

                        <div class="book-detail-meta-grid">
                            <div class="meta-card">
                                <div class="meta-card-label">Catégorie</div>
                                <div class="meta-card-value"><?= e(!empty($livre->categorie) ? $livre->categorie : 'Non classé') ?></div>
                            </div>
                            <div class="meta-card">
                                <div class="meta-card-label">ISBN</div>
                                <div class="meta-card-value"><?= e(!empty($livre->isbn) ? $livre->isbn : 'Non renseigné') ?></div>
                            </div>
                            <div class="meta-card">
                                <div class="meta-card-label">Année</div>
                                <div class="meta-card-value"><?= e($livre->annee !== null && $livre->annee !== '' ? (string) $livre->annee : '—') ?></div>
                            </div>
                        </div>

                        <div class="book-detail-description">
                            <h2>Présentation de l'ouvrage</h2>
                            <p>
                                <?= !empty($livre->description) ? nl2br(e($livre->description)) : 'Aucune description renseignée pour cet ouvrage.' ?>
                            </p>
                        </div>
                    </div>

                    <div class="book-detail-actions">
                        <a href="<?= e($retour ?? '/livres') ?>" class="biblio-btn-secondary">Retour au catalogue</a>

                        <?php if (estGestionnaire()) { ?>
                            <a href="/livres/<?= e((string) $livre->id) ?>/modifier" class="biblio-btn-primary">Modifier</a>
                            <form method="post" action="/livres/<?= e((string) $livre->id) ?>/archiver" onsubmit="if(!confirm('Archiver ce livre ?')) return false; var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                                <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">
                                <button type="submit" class="biblio-btn-danger">Archiver</button>
                            </form>
                        <?php } ?>
                    </div>
                </div>
            </article>
        </div>
    </main>

<?php include __DIR__ . '/../partials/public_footer.php'; ?>

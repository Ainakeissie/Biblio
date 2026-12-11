<?php
$livres = $livres ?? [];
$pageCourante = 'livres';
$titre = 'Corbeille — Biblio';
include __DIR__ . '/../partials/public_header.php';
?>

    <main class="page-section">
        <div class="container">
            <a href="/livres" class="back-link">← Retour aux livres</a>

            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Archives du catalogue</div>
                    <h1 class="page-title">Corbeille</h1>
                    <p class="page-subtitle">
                        Consultez les ouvrages archivés et restaurez-les à tout moment dans le catalogue actif.
                    </p>
                </div>
                <div class="page-actions">
                    <span class="biblio-pill is-neutral"><?= count($livres) ?> archivé<?= count($livres) > 1 ? 's' : '' ?></span>
                </div>
            </div>

            <?php if (empty($livres)) { ?>
                <div class="empty-shelf">
                    Aucun livre archivé dans la corbeille.
                </div>
            <?php } else { ?>
                <div class="biblio-table-card">
                    <div class="biblio-table-wrap">
                        <table class="biblio-table">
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
                                        <td><strong><?= e($livre->titre) ?></strong></td>
                                        <td><?= e($livre->auteur) ?></td>
                                        <td style="display:flex;gap:8px;align-items:center;">
                                            <form method="post" action="/livres/<?= e((string) $livre->id) ?>/restaurer">
                                                <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">
                                                <button type="submit" class="biblio-btn-secondary biblio-btn-sm">Restaurer</button>
                                            </form>
                                            <form method="post" action="/livres/<?= e((string) $livre->id) ?>/supprimer" onsubmit="if(!confirm('Supprimer définitivement ce livre ? Cette action est irréversible.')){event.preventDefault();return false;}">
                                                <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">
                                                <button type="submit" class="biblio-btn-danger biblio-btn-sm">Supprimer définitivement</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php } ?>
        </div>
    </main>

<?php include __DIR__ . '/../partials/public_footer.php'; ?>

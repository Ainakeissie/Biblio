<?php
$membres = $membres ?? [];
$recherche = $recherche ?? '';
$pageCourante = 'membres';
$titre = 'Membres — Biblio';
include __DIR__ . '/../partials/public_header.php';
?>

    <main class="page-section">
        <div class="container">
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Gestion</div>
                    <h1 class="page-title">Membres</h1>
                    <p class="page-subtitle">
                        Recherchez un membre par nom ou e-mail et consultez le nombre de ses emprunts.
                    </p>
                </div>
                <div class="page-actions">
                    <span class="biblio-pill is-accent"><?= count($membres) ?> membre<?= count($membres) > 1 ? 's' : '' ?></span>
                </div>
            </div>

            <form method="get" action="/membres" class="biblio-toolbar">
                <div class="biblio-toolbar-grow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input
                        type="text"
                        id="recherche"
                        name="recherche"
                        value="<?= e($recherche) ?>"
                        placeholder="Rechercher par nom ou e-mail…"
                        aria-label="Recherche (nom ou e-mail)"
                        class="biblio-input"
                    >
                </div>
                <button type="submit" class="biblio-btn-primary">Rechercher</button>
                <?php if ($recherche !== '') { ?>
                    <a href="/membres" class="biblio-btn-secondary">Réinitialiser</a>
                <?php } ?>
            </form>

            <?php if (empty($membres)) { ?>
                <div class="empty-shelf">
                    Aucun membre trouvé<?= $recherche !== '' ? ' pour « ' . e($recherche) . ' »' : '' ?>.
                </div>
            <?php } else { ?>
                <div class="biblio-table-card">
                    <div class="biblio-table-wrap">
                        <table class="biblio-table">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>E-mail</th>
                                    <th>Emprunts en cours / total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($membres as $membre) { ?>
                                    <tr>
                                        <td><a href="/membres/<?= e((string) ($membre['id'] ?? '')) ?>" class="biblio-table-link"><strong><?= e((string) ($membre['nom'] ?? '')) ?></strong></a></td>
                                        <td><?= e((string) ($membre['email'] ?? '')) ?></td>
                                        <td><?= e((string) ($membre['nb_en_cours'] ?? 0)) ?> / <?= e((string) ($membre['nb_total'] ?? 0)) ?></td>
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

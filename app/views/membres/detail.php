<?php
$membre = $membre ?? null;
$emprunts = $emprunts ?? [];
$pageCourante = 'membres';
$titre = ($membre !== null ? $membre['nom'] : 'Fiche membre') . ' — Biblio';
include __DIR__ . '/../partials/public_header.php';
?>

    <main class="page-section">
        <div class="container">
            <a href="/membres" class="back-link">← Retour à la liste</a>

            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Membre</div>
                    <h1 class="page-title"><?= e((string) ($membre['nom'] ?? '')) ?></h1>
                    <p class="page-subtitle"><?= e((string) ($membre['email'] ?? '')) ?></p>
                </div>
                <div class="page-actions">
                    <a href="/emprunts/nouveau?membre=<?= e((string) ($membre['id'] ?? '')) ?>" class="biblio-btn-primary">Enregistrer un emprunt</a>
                </div>
            </div>

            <div class="meta-cards-grid">
                <div class="meta-card">
                    <div class="meta-card-label">Nom</div>
                    <div class="meta-card-value"><?= e((string) ($membre['nom'] ?? '')) ?></div>
                </div>
                <div class="meta-card">
                    <div class="meta-card-label">E-mail</div>
                    <div class="meta-card-value"><?= e((string) ($membre['email'] ?? '')) ?></div>
                </div>
                <div class="meta-card">
                    <div class="meta-card-label">Rôle</div>
                    <div class="meta-card-value"><?= e((string) ($membre['role'] ?? 'membre')) ?></div>
                </div>
                <div class="meta-card">
                    <div class="meta-card-label">Emprunts</div>
                    <div class="meta-card-value"><?= e((string) count($emprunts)) ?></div>
                </div>
            </div>

            <?php if (empty($emprunts)) { ?>
                <div class="empty-shelf">Aucun emprunt trouvé.</div>
            <?php } else { ?>
                <div class="biblio-table-card">
                    <div class="biblio-table-wrap">
                        <table class="biblio-table">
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
                                    <?php $statutClasse = $emprunt->statut === 'termine' ? 'is-success' : ($emprunt->statut === 'en_retard' ? 'is-danger' : 'is-accent'); ?>
                                    <tr>
                                        <td><a href="/emprunts/<?= e((string) $emprunt->id) ?>" class="biblio-table-link"><?= e((string) $emprunt->id) ?></a></td>
                                        <td><?= e(formatDate($emprunt->date_emprunt ?? null)) ?></td>
                                        <td><?= e(formatDate($emprunt->date_retour_prevue ?? null)) ?></td>
                                        <td><span class="biblio-pill <?= $statutClasse ?>"><?= e(libelleStatut((string) $emprunt->statut)) ?></span></td>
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

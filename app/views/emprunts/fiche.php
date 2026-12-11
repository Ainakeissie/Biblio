<?php
$emprunt = $emprunt ?? null;
$lignes = $lignes ?? [];
$role = $_SESSION['role'] ?? '';
$estGestionnaire = ($role === 'gestionnaire' || $role === 'admin');
$lienRetourListe = $estGestionnaire ? '/emprunts' : '/mes-emprunts';
$pageCourante = 'emprunts';
$titre = ($emprunt !== null ? 'Emprunt n° ' . $emprunt->id : 'Fiche emprunt') . ' — Biblio';
include __DIR__ . '/../partials/public_header.php';
?>

    <main class="page-section">
        <div class="container">
            <a href="<?= e($lienRetourListe) ?>" class="back-link">← Retour à la liste</a>

            <?php if ($emprunt === null) { ?>
                <div class="biblio-card">
                    <h1 class="page-title">Emprunt introuvable</h1>
                    <p class="page-subtitle">Ce dossier d'emprunt n'existe pas ou n'est plus accessible.</p>
                </div>
            <?php } else { ?>
                <?php
                $statutRaw = (string) ($emprunt->statut ?? '');
                $statutClasse = $statutRaw === 'termine' ? 'is-success' : ($statutRaw === 'en_retard' ? 'is-danger' : 'is-accent');
                $nbLignes = count($lignes);
                $nbNonRendus = 0;
                foreach ($lignes as $l) {
                    if (empty($l['date_retour'])) {
                        $nbNonRendus++;
                    }
                }
                ?>
                <div class="page-header">
                    <div>
                        <div class="page-eyebrow">Dossier d'emprunt</div>
                        <h1 class="page-title">Emprunt n° <?= e((string) $emprunt->id) ?></h1>
                        <p class="page-subtitle"><?= e((string) $nbLignes) ?> livre(s), dont <?= e((string) $nbNonRendus) ?> non rendu(s)</p>
                    </div>
                    <div class="page-actions">
                        <span class="biblio-pill <?= $statutClasse ?>"><?= e(libelleStatut($statutRaw)) ?></span>
                    </div>
                </div>

                <div class="meta-cards-grid">
                    <div class="meta-card">
                        <div class="meta-card-label">Membre</div>
                        <div class="meta-card-value">
                            <?php if ($estGestionnaire) { ?>
                                <a href="/membres/<?= e((string) $emprunt->utilisateur_id) ?>" class="biblio-table-link">
                                    <?= e($emprunt->nom_membre ?? '') ?>
                                </a>
                            <?php } else { ?>
                                <?= e($emprunt->nom_membre ?? '') ?>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="meta-card">
                        <div class="meta-card-label">Date d'emprunt</div>
                        <div class="meta-card-value"><?= e(formatDate($emprunt->date_emprunt ?? null)) ?></div>
                    </div>
                    <div class="meta-card">
                        <div class="meta-card-label">Date de retour prévue</div>
                        <div class="meta-card-value"><?= e(formatDate($emprunt->date_retour_prevue ?? null)) ?></div>
                    </div>
                    <div class="meta-card">
                        <div class="meta-card-label">Statut</div>
                        <div class="meta-card-value"><?= e(libelleStatut($statutRaw)) ?></div>
                    </div>
                </div>

                <div class="biblio-table-card">
                    <div class="biblio-table-wrap">
                        <table class="biblio-table">
                            <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Auteur</th>
                                    <th>Retour</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($lignes)) { ?>
                                    <tr>
                                        <td colspan="3">Aucune ligne enregistrée dans cet emprunt.</td>
                                    </tr>
                                <?php } else { ?>
                                    <?php foreach ($lignes as $ligne) { ?>
                                        <tr>
                                            <td>
                                                <a href="/livres/<?= e((string) ($ligne['livre_id'] ?? '')) ?>" class="biblio-table-link">
                                                    <?= e((string) ($ligne['titre'] ?? '')) ?>
                                                </a>
                                            </td>
                                            <td><?= e((string) ($ligne['auteur'] ?? '')) ?></td>
                                            <td>
                                                <?php if (!empty($ligne['date_retour'])) { ?>
                                                    <span class="biblio-pill is-success">
                                                        Rendu le <?= e(formatDate($ligne['date_retour'])) ?>
                                                    </span>
                                                <?php } else { ?>
                                                    <div class="biblio-inline-form">
                                                        <span class="biblio-pill is-warning">Non rendu</span>
                                                        <?php if ($estGestionnaire) { ?>
                                                            <form method="post" action="/emprunts/<?= e((string) $emprunt->id) ?>/lignes/<?= e((string) ($ligne['id'] ?? '')) ?>/retour" onsubmit="if(!confirm('Marquer ce livre comme rendu ?')) return false; var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                                                                <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">
                                                                <button type="submit" class="biblio-btn-secondary biblio-btn-sm">Marquer comme rendu</button>
                                                            </form>
                                                        <?php } ?>
                                                    </div>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php } ?>
        </div>
    </main>

<?php include __DIR__ . '/../partials/public_footer.php'; ?>

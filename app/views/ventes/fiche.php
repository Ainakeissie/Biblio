<?php
$vente = $vente ?? null;
$lignes = $lignes ?? [];
$historique = $historique ?? [];
$statutsPossibles = $statutsPossibles ?? [];
$role = $_SESSION['role'] ?? '';
$estGestionnaire = ($role === 'gestionnaire' || $role === 'admin');
$lienRetourListe = $estGestionnaire ? '/ventes' : '/mes-achats';
$pageCourante = 'ventes';
$titre = ($vente !== null ? 'Vente n° ' . $vente->id : 'Fiche vente') . ' — Biblio';
include __DIR__ . '/../partials/public_header.php';
?>

    <main class="page-section">
        <div class="container">
            <a href="<?= e($lienRetourListe) ?>" class="back-link">← Retour à la liste</a>

            <?php if ($vente === null) { ?>
                <div class="biblio-card">
                    <h1 class="page-title">Vente introuvable</h1>
                    <p class="page-subtitle">Cette vente n'existe pas ou n'est plus accessible.</p>
                </div>
            <?php } else { ?>
                <?php
                $statutRaw = (string) ($vente->statut ?? 'confirmee');
                $statutClasse = $statutRaw === 'confirmee' ? 'is-success' : ($statutRaw === 'annulee' ? 'is-danger' : 'is-accent');
                ?>
                <div class="page-header">
                    <div>
                        <div class="page-eyebrow">Dossier de vente</div>
                        <h1 class="page-title">Vente n° <?= e((string) $vente->id) ?></h1>
                    </div>
                    <div class="page-actions">
                        <span class="biblio-pill <?= $statutClasse ?>"><?= e(libelleStatutVente($statutRaw)) ?></span>
                    </div>
                </div>

                <div class="meta-cards-grid">
                    <div class="meta-card">
                        <div class="meta-card-label">Membre</div>
                        <div class="meta-card-value"><?= e((string) ($vente->membre_nom ?? '')) ?></div>
                    </div>
                    <div class="meta-card">
                        <div class="meta-card-label">Date de vente</div>
                        <div class="meta-card-value"><?= e(formatDate($vente->date_vente ?? null)) ?></div>
                    </div>
                    <div class="meta-card">
                        <div class="meta-card-label">Statut</div>
                        <div class="meta-card-value"><?= e(libelleStatutVente($statutRaw)) ?></div>
                    </div>
                    <div class="meta-card">
                        <div class="meta-card-label">Total</div>
                        <div class="meta-card-value"><?= e(formatPrix(isset($vente->total) ? (int) $vente->total : null)) ?></div>
                    </div>
                </div>

                <div class="biblio-card" style="margin-top:24px;">
                    <h2 class="section-title" style="margin-bottom:16px;">Lignes de la vente</h2>
                    <div class="biblio-table-wrap">
                        <table class="biblio-table">
                            <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Auteur</th>
                                    <th>Quantité</th>
                                    <th>Prix unitaire</th>
                                    <th>Sous-total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lignes as $ligne) { ?>
                                    <tr>
                                        <td>
                                            <a href="/livres/<?= e((string) ($ligne['livre_id'] ?? '')) ?>" class="biblio-table-link">
                                                <?= e((string) ($ligne['titre'] ?? '')) ?>
                                            </a>
                                        </td>
                                        <td><?= e((string) ($ligne['auteur'] ?? '')) ?></td>
                                        <td><?= e((string) ($ligne['quantite'] ?? 0)) ?></td>
                                        <td><?= e(formatPrix(isset($ligne['prix_unitaire']) ? (int) $ligne['prix_unitaire'] : null)) ?></td>
                                        <td><?= e(formatPrix(isset($ligne['sous_total']) ? (int) $ligne['sous_total'] : null)) ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" style="text-align:right;">Total</th>
                                    <th><?= e(formatPrix(isset($vente->total) ? (int) $vente->total : null)) ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <?php if ($estGestionnaire && !empty($statutsPossibles)) { ?>
                    <div class="biblio-card" style="margin-top:24px;">
                        <h2 class="section-title" style="margin-bottom:16px;">Changer le statut</h2>
                        <form method="post" action="/ventes/<?= e((string) $vente->id) ?>/statut" class="biblio-form" style="max-width:420px;">
                            <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">
                            <div class="biblio-field">
                                <label for="statut" class="auth-label">Nouveau statut</label>
                                <select name="statut" id="statut" class="biblio-select">
                                    <?php foreach ($statutsPossibles as $statut) { ?>
                                        <option value="<?= e($statut) ?>"><?= e(libelleStatutVente($statut)) ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="biblio-form-actions">
                                <button type="submit" class="biblio-btn-primary">Mettre à jour le statut</button>
                            </div>
                        </form>
                        <p class="page-subtitle" style="margin-top:10px;">
                            Transitions autorisées : <?= e(libelleStatutVente($statutRaw)) ?> → <?= e(implode(', ', array_map('libelleStatutVente', $statutsPossibles))) ?>.
                        </p>
                    </div>
                <?php } ?>

                <div class="biblio-card" style="margin-top:24px;">
                    <h2 class="section-title" style="margin-bottom:16px;">Historique des statuts</h2>
                    <?php if (empty($historique)) { ?>
                        <p class="page-subtitle">Aucun historique disponible.</p>
                    <?php } else { ?>
                        <div class="biblio-table-wrap">
                            <table class="biblio-table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Ancien statut</th>
                                        <th>Nouveau statut</th>
                                        <th>Par</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($historique as $h) { ?>
                                        <tr>
                                            <td><?= e(formatDate($h['date_changement'] ?? null)) ?> <?= e(isset($h['date_changement']) ? substr((string)$h['date_changement'], 11, 5) : '') ?></td>
                                            <td><?= e($h['ancien_statut'] ? libelleStatutVente($h['ancien_statut']) : '— (création)') ?></td>
                                            <td><?= e(libelleStatutVente($h['nouveau_statut'] ?? '')) ?></td>
                                            <td><?= e((string) ($h['utilisateur_nom'] ?? '')) ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </main>

<?php include __DIR__ . '/../partials/public_footer.php'; ?>

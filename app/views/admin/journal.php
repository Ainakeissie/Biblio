<?php
$journaux = $journaux ?? [];
$actions = $actions ?? [];
$utilisateurs = $utilisateurs ?? [];
$filtres = $filtres ?? [];
$page = $page ?? 1;
$nbPages = $nbPages ?? 1;
$total = $total ?? 0;
$pageCourante = 'admin';
$titre = 'Journal des actions — Biblio';
include __DIR__ . '/../partials/public_header.php';

function libelleActionAudit($action)
{
    $labels = [
        'connexion_echouee' => 'Connexion échouée',
        'suppression_logique' => 'Suppression logique',
        'suppression_definitive' => 'Suppression définitive',
        'role_modifie' => 'Changement de rôle',
    ];
    return $labels[$action] ?? $action;
}
?>

    <main class="page-section">
        <div class="container">
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Administration</div>
                    <h1 class="page-title">Journal des actions</h1>
                    <p class="page-subtitle">
                        Historique des actions sensibles (connexions échouées, suppressions, changements de rôle). Aucune donnée sensible (mot de passe, jeton) n'est enregistrée.
                    </p>
                </div>
                <div class="page-actions">
                    <span class="biblio-pill is-accent"><?= (int) $total ?> entrée<?= ((int) $total) > 1 ? 's' : '' ?></span>
                </div>
            </div>

            <form method="get" action="/admin/journal" class="biblio-toolbar" style="flex-wrap:wrap;gap:12px;">
                <div>
                    <label class="auth-label" for="action">Action</label>
                    <select name="action" id="action" class="biblio-select">
                        <option value="">Toutes</option>
                        <?php foreach ($actions as $a) { ?>
                            <option value="<?= e((string) $a) ?>" <?= ((string) ($filtres['action'] ?? '') === (string) $a) ? 'selected' : '' ?>>
                                <?= e(libelleActionAudit((string) $a)) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div>
                    <label class="auth-label" for="utilisateur_id">Utilisateur</label>
                    <select name="utilisateur_id" id="utilisateur_id" class="biblio-select">
                        <option value="0">Tous</option>
                        <?php foreach ($utilisateurs as $u) { ?>
                            <?php $uid = (int) ($u['id'] ?? 0); ?>
                            <option value="<?= $uid ?>" <?= ((int) ($filtres['utilisateur_id'] ?? 0) === $uid) ? 'selected' : '' ?>>
                                <?= e((string) ($u['nom'] ?? '')) ?> (<?= e((string) ($u['email'] ?? '')) ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div>
                    <label class="auth-label" for="date_debut">Date début</label>
                    <input type="date" name="date_debut" id="date_debut" class="biblio-input" value="<?= e((string) ($filtres['date_debut'] ?? '')) ?>">
                </div>
                <div>
                    <label class="auth-label" for="date_fin">Date fin</label>
                    <input type="date" name="date_fin" id="date_fin" class="biblio-input" value="<?= e((string) ($filtres['date_fin'] ?? '')) ?>">
                </div>
                <div style="align-self:flex-end;display:flex;gap:8px;">
                    <button type="submit" class="biblio-btn-primary">Filtrer</button>
                    <a href="/admin/journal" class="biblio-btn-secondary">Réinitialiser</a>
                </div>
            </form>

            <?php if (empty($journaux)) { ?>
                <div class="empty-shelf">Aucune entrée dans le journal pour ces filtres.</div>
            <?php } else { ?>
                <div class="biblio-table-card">
                    <div class="biblio-table-wrap">
                        <table class="biblio-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Action</th>
                                    <th>Utilisateur</th>
                                    <th>Cible</th>
                                    <th>Détails</th>
                                    <th>IP</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($journaux as $j) { ?>
                                    <tr>
                                        <td><?= e(formatDate($j['date_action'] ?? null)) ?> <?= e(isset($j['date_action']) ? substr((string) $j['date_action'], 11, 8) : '') ?></td>
                                        <td><span class="biblio-pill is-neutral"><?= e(libelleActionAudit((string) ($j['action'] ?? ''))) ?></span></td>
                                        <td>
                                            <?php if (!empty($j['utilisateur_nom'])) { ?>
                                                <?= e((string) $j['utilisateur_nom']) ?><br>
                                                <small><?= e((string) ($j['utilisateur_email'] ?? '')) ?></small>
                                            <?php } else { ?>
                                                <span class="page-subtitle">—</span>
                                            <?php } ?>
                                        </td>
                                        <td><?= e((string) ($j['cible'] ?? '—')) ?></td>
                                        <td><?= e((string) ($j['details'] ?? '—')) ?></td>
                                        <td><?= e((string) ($j['ip'] ?? '—')) ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <?php if ($nbPages > 1) { ?>
                    <div style="display:flex;gap:8px;align-items:center;margin-top:16px;flex-wrap:wrap;">
                        <?php
                        $queryBase = $filtres;
                        for ($p = 1; $p <= $nbPages; $p++) {
                            $queryBase['page'] = $p;
                            $url = '/admin/journal?' . http_build_query($queryBase);
                        ?>
                            <?php if ($p === (int) $page) { ?>
                                <span class="biblio-pill is-accent"><?= $p ?></span>
                            <?php } else { ?>
                                <a class="biblio-pill is-neutral" href="<?= e($url) ?>"><?= $p ?></a>
                            <?php } ?>
                        <?php } ?>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </main>

<?php include __DIR__ . '/../partials/public_footer.php'; ?>

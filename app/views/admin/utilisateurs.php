<?php
$utilisateurs = $utilisateurs ?? [];
$recherche = $recherche ?? '';
$monId = (int) (idConnecte() ?? 0);
$roles = ['membre', 'gestionnaire', 'admin'];
$pageCourante = 'admin';
$titre = 'Gestion des comptes — Biblio';
include __DIR__ . '/../partials/public_header.php';
?>

    <main class="page-section">
        <div class="container">
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Administration</div>
                    <h1 class="page-title">Gestion des comptes</h1>
                    <p class="page-subtitle">
                        Recherchez un utilisateur, vérifiez l'état de son adresse e-mail et ajustez ses droits d'accès.
                    </p>
                </div>
                <div class="page-actions">
                    <span class="biblio-pill is-accent"><?= count($utilisateurs) ?> compte<?= count($utilisateurs) > 1 ? 's' : '' ?></span>
                </div>
            </div>

            <form method="get" action="/admin/utilisateurs" class="biblio-toolbar">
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
                    <a href="/admin/utilisateurs" class="biblio-btn-secondary">Réinitialiser</a>
                <?php } ?>
            </form>

            <?php if (empty($utilisateurs)) { ?>
                <div class="empty-shelf">
                    Aucun compte trouvé<?= $recherche !== '' ? ' pour « ' . e($recherche) . ' »' : '' ?>.
                </div>
            <?php } else { ?>
                <div class="biblio-table-card">
                    <div class="biblio-table-wrap">
                        <table class="biblio-table">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>E-mail</th>
                                    <th>E-mail vérifié</th>
                                    <th>Rôle</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($utilisateurs as $u) { ?>
                                    <?php
                                    $idUtilisateur = (int) ($u['id'] ?? 0);
                                    $roleCourant = (string) ($u['role'] ?? 'membre');
                                    $roleClasse = $roleCourant === 'admin' ? 'is-danger' : ($roleCourant === 'gestionnaire' ? 'is-accent' : 'is-neutral');
                                    $estVerifie = !empty($u['email_verifie_le']);
                                    ?>
                                    <tr>
                                        <td><strong><?= e((string) ($u['nom'] ?? '')) ?></strong></td>
                                        <td><?= e((string) ($u['email'] ?? '')) ?></td>
                                        <td>
                                            <span class="biblio-pill <?= $estVerifie ? 'is-success' : 'is-warning' ?>">
                                                <?= $estVerifie ? 'Oui' : 'Non' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="biblio-pill <?= $roleClasse ?>">
                                                <?= e($roleCourant) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($idUtilisateur === $monId) { ?>
                                                <span class="biblio-pill is-neutral">Vous</span>
                                            <?php } else { ?>
                                                <form method="post" action="/admin/utilisateurs/<?= $idUtilisateur ?>/role" class="biblio-inline-form" onsubmit="if(!confirm('Changer le rôle de cette personne ?')) return false; var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                                                    <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">
                                                    <select name="role" aria-label="Rôle pour <?= e((string) ($u['nom'] ?? '')) ?>" class="biblio-select">
                                                        <?php foreach ($roles as $role) { ?>
                                                            <option value="<?= e($role) ?>" <?= ($roleCourant === $role) ? 'selected' : '' ?>>
                                                                <?= e($role) ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <button type="submit" class="biblio-btn-secondary biblio-btn-sm">Modifier</button>
                                                </form>
                                            <?php } ?>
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

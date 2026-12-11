<?php
$erreurs = $erreurs ?? [];
$saisie = $saisie ?? [];
$membres = $membres ?? [];
$livres = $livres ?? [];
$livreIdsSelectionnes = array_map('intval', $saisie['livre_ids'] ?? []);
$pageCourante = 'emprunts';
$titre = 'Nouvel emprunt — Biblio';
include __DIR__ . '/../partials/public_header.php';
?>

    <main class="page-section">
        <div class="container">
            <a href="/emprunts" class="back-link">← Retour aux emprunts</a>

            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Gestion des prêts</div>
                    <h1 class="page-title">Nouvel emprunt</h1>
                    <p class="page-subtitle">
                        Sélectionnez le lecteur, les ouvrages disponibles à emprunter et la date de retour prévue.
                    </p>
                </div>
            </div>

            <div class="biblio-card biblio-card-narrow">
                <?php if (!empty($erreurs['general'])) { ?>
                    <div class="auth-alert" role="alert"><?= e($erreurs['general']) ?></div>
                <?php } ?>

                <form method="post" action="/emprunts" class="biblio-form" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                    <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">

                    <div class="biblio-field">
                        <label for="membre_id" class="auth-label">Membre</label>
                        <select name="membre_id" id="membre_id" class="biblio-select<?= !empty($erreurs['membre_id']) ? ' has-error' : '' ?>">
                            <option value="">-- Choisir un membre --</option>
                            <?php foreach ($membres as $membre) { ?>
                                <?php $idMembre = (int) ($membre['id'] ?? 0); ?>
                                <option value="<?= $idMembre ?>" <?= ((string) $idMembre === (string) ($saisie['membre_id'] ?? '')) ? 'selected' : '' ?>>
                                    <?= e(($membre['nom'] ?? '') . ' (' . ($membre['email'] ?? '') . ')') ?>
                                </option>
                            <?php } ?>
                        </select>
                        <?php if (!empty($erreurs['membre_id'])) { ?>
                            <p class="auth-field-error"><?= e($erreurs['membre_id']) ?></p>
                        <?php } ?>
                    </div>

                    <div class="biblio-field">
                        <div class="loan-books-header">
                            <span class="auth-label">Livres disponibles (<?= count($livres) ?>)</span>
                            <span class="biblio-pill is-accent" id="loanSelectedCount"><?= count($livreIdsSelectionnes) ?> sélectionné(s)</span>
                        </div>

                        <?php if (empty($livres)) { ?>
                            <div class="empty-shelf">Aucun livre disponible pour le moment.</div>
                        <?php } else { ?>
                            <input
                                type="search"
                                id="loanBookFilter"
                                class="biblio-input"
                                placeholder="Filtrer les livres par titre ou auteur…"
                                aria-label="Filtrer les livres disponibles"
                            >
                            <div class="loan-books-list" id="loanBooksList">
                                <?php foreach ($livres as $livre) { ?>
                                    <?php
                                    $idLivre = (int) ($livre['id'] ?? 0);
                                    $titreLivre = (string) ($livre['titre'] ?? '');
                                    $auteurLivre = (string) ($livre['auteur'] ?? '');
                                    ?>
                                    <label class="loan-book-option" data-search="<?= e(mb_strtolower($titreLivre . ' ' . $auteurLivre, 'UTF-8')) ?>">
                                        <input
                                            type="checkbox"
                                            name="livre_ids[]"
                                            value="<?= $idLivre ?>"
                                            <?= in_array($idLivre, $livreIdsSelectionnes, true) ? 'checked' : '' ?>
                                        >
                                        <span>
                                            <span class="loan-book-title"><?= e($titreLivre) ?></span>
                                            <span class="loan-book-author"><?= e($auteurLivre) ?></span>
                                        </span>
                                    </label>
                                <?php } ?>
                            </div>
                        <?php } ?>

                        <?php if (!empty($erreurs['livre_ids'])) { ?>
                            <p class="auth-field-error"><?= e($erreurs['livre_ids']) ?></p>
                        <?php } ?>
                    </div>

                    <div class="biblio-field">
                        <label for="date_retour_prevue" class="auth-label">Date de retour prévue</label>
                        <input
                            type="date"
                            name="date_retour_prevue"
                            id="date_retour_prevue"
                            value="<?= e((string) ($saisie['date_retour_prevue'] ?? '')) ?>"
                            class="biblio-input<?= !empty($erreurs['date_retour_prevue']) ? ' has-error' : '' ?>"
                        >
                        <?php if (!empty($erreurs['date_retour_prevue'])) { ?>
                            <p class="auth-field-error"><?= e($erreurs['date_retour_prevue']) ?></p>
                        <?php } ?>
                    </div>

                    <div class="biblio-form-actions">
                        <button type="submit" class="biblio-btn-primary">Enregistrer l'emprunt</button>
                        <a href="/emprunts" class="biblio-btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
    (function () {
        var filterInput = document.getElementById('loanBookFilter');
        var list = document.getElementById('loanBooksList');
        var countBadge = document.getElementById('loanSelectedCount');
        if (!list) return;

        function updateCount() {
            if (!countBadge) return;
            var checked = list.querySelectorAll('input[type="checkbox"]:checked').length;
            countBadge.textContent = checked + ' sélectionné(s)';
        }

        list.addEventListener('change', updateCount);

        if (filterInput) {
            filterInput.addEventListener('input', function () {
                var q = filterInput.value.trim().toLowerCase();
                list.querySelectorAll('.loan-book-option').forEach(function (opt) {
                    var text = opt.getAttribute('data-search') || '';
                    opt.style.display = (!q || text.indexOf(q) !== -1) ? '' : 'none';
                });
            });
        }
    })();
    </script>

<?php include __DIR__ . '/../partials/public_footer.php'; ?>

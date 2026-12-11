<?php
$erreurs = $erreurs ?? [];
$saisie = $saisie ?? [];
$membres = $membres ?? [];
$livres = $livres ?? [];
$lignesSaisie = $saisie['lignes'] ?? [['livre_id' => '', 'quantite' => '1']];
$pageCourante = 'ventes';
$titre = 'Nouvelle vente — Biblio';
include __DIR__ . '/../partials/public_header.php';
?>

    <main class="page-section">
        <div class="container">
            <a href="/ventes" class="back-link">← Retour aux ventes</a>

            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Gestion des ventes</div>
                    <h1 class="page-title">Nouvelle vente</h1>
                    <p class="page-subtitle">Sélectionnez le membre et les livres à vendre. Le prix est celui du livre au moment de la vente.</p>
                </div>
            </div>

            <div class="biblio-card biblio-card-narrow">
                <?php if (!empty($erreurs['general'])) { ?>
                    <div class="auth-alert" role="alert"><?= e($erreurs['general']) ?></div>
                <?php } ?>

                <form method="post" action="/ventes" class="biblio-form">
                    <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">

                    <div class="biblio-field">
                        <label for="membre_id" class="auth-label">Membre</label>
                        <select name="membre_id" id="membre_id" class="biblio-select<?= !empty($erreurs['membre_id']) ? ' has-error' : '' ?>">
                            <option value="">-- Choisir un membre --</option>
                            <?php foreach ($membres as $membre) { ?>
                                <?php $idMembre = (int) ($membre['id'] ?? 0); ?>
                                <option value="<?= $idMembre ?>" <?= ((string) $idMembre === (string) ($saisie['membre_id'] ?? '')) ? 'selected' : '' ?>>
                                    <?= e($membre['nom'] ?? '') ?> (<?= e($membre['email'] ?? '') ?>)
                                </option>
                            <?php } ?>
                        </select>
                        <?php if (!empty($erreurs['membre_id'])) { ?><p class="auth-field-error"><?= e($erreurs['membre_id']) ?></p><?php } ?>
                    </div>

                    <div class="biblio-field">
                        <label class="auth-label">Lignes de vente</label>
                        <?php if (!empty($erreurs['lignes'])) { ?><p class="auth-field-error"><?= e($erreurs['lignes']) ?></p><?php } ?>

                        <div id="lignes-vente">
                            <?php foreach ($lignesSaisie as $index => $ligne) { ?>
                                <div class="ligne-vente" style="display:flex;gap:8px;align-items:flex-end;margin-bottom:10px;flex-wrap:wrap;">
                                    <div style="flex:1;min-width:220px;">
                                        <label class="auth-label" for="livre_id_<?= (int) $index ?>">Livre</label>
                                        <select name="livre_id[]" id="livre_id_<?= (int) $index ?>" class="biblio-select">
                                            <option value="">-- Choisir un livre --</option>
                                            <?php foreach ($livres as $livre) { ?>
                                                <?php $idLivre = (int) ($livre['id'] ?? 0); ?>
                                                <option value="<?= $idLivre ?>" <?= ((string) $idLivre === (string) ($ligne['livre_id'] ?? '')) ? 'selected' : '' ?>>
                                                    <?= e($livre['titre'] ?? '') ?> — <?= e(formatPrix($livre['prix'] ?? null)) ?> (stock: <?= e((string) ($livre['stock_vente'] ?? 0)) ?>)
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div style="width:120px;">
                                        <label class="auth-label" for="quantite_<?= (int) $index ?>">Quantité</label>
                                        <input type="number" min="1" name="quantite[]" id="quantite_<?= (int) $index ?>" class="biblio-input" value="<?= e((string) ($ligne['quantite'] ?? '1')) ?>">
                                    </div>
                                    <div>
                                        <button type="button" class="biblio-btn-secondary" onclick="retirerLigne(this)">Retirer</button>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>

                        <button type="button" class="biblio-btn-secondary" id="ajouter-ligne">Ajouter une ligne</button>
                    </div>

                    <div class="biblio-form-actions">
                        <button type="submit" class="biblio-btn-primary">Enregistrer la vente</button>
                        <a href="/ventes" class="biblio-btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <template id="modele-ligne-vente">
        <div class="ligne-vente" style="display:flex;gap:8px;align-items:flex-end;margin-bottom:10px;flex-wrap:wrap;">
            <div style="flex:1;min-width:220px;">
                <label class="auth-label">Livre</label>
                <select name="livre_id[]" class="biblio-select">
                    <option value="">-- Choisir un livre --</option>
                    <?php foreach ($livres as $livre) { ?>
                        <?php $idLivre = (int) ($livre['id'] ?? 0); ?>
                        <option value="<?= $idLivre ?>">
                            <?= e($livre['titre'] ?? '') ?> — <?= e(formatPrix($livre['prix'] ?? null)) ?> (stock: <?= e((string) ($livre['stock_vente'] ?? 0)) ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div style="width:120px;">
                <label class="auth-label">Quantité</label>
                <input type="number" min="1" name="quantite[]" class="biblio-input" value="1">
            </div>
            <div>
                <button type="button" class="biblio-btn-secondary" onclick="retirerLigne(this)">Retirer</button>
            </div>
        </div>
    </template>

    <script>
    function retirerLigne(bouton) {
        var lignes = document.querySelectorAll('#lignes-vente .ligne-vente');
        if (lignes.length <= 1) {
            // garder une ligne vide
            var selects = lignes[0].querySelectorAll('select');
            var inputs = lignes[0].querySelectorAll('input[type="number"]');
            selects.forEach(function(s){ s.value = ''; });
            inputs.forEach(function(i){ i.value = '1'; });
            return;
        }
        bouton.closest('.ligne-vente').remove();
    }
    document.getElementById('ajouter-ligne').addEventListener('click', function () {
        var tpl = document.getElementById('modele-ligne-vente');
        document.getElementById('lignes-vente').appendChild(tpl.content.firstElementChild.cloneNode(true));
    });
    </script>

<?php include __DIR__ . '/../partials/public_footer.php'; ?>

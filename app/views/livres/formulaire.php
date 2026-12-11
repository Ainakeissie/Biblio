<?php
$titrePage = $titrePage ?? 'Formulaire livre';
$action = $action ?? '/livres/ajouter';
$donnees = $donnees ?? [];
$erreurs = $erreurs ?? [];
$pageCourante = 'livres';
$titre = $titrePage . ' — Biblio';
include __DIR__ . '/../partials/public_header.php';
?>

    <main class="page-section">
        <div class="container">
            <a href="/livres" class="back-link">← Retour aux livres</a>

            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Gestion du catalogue</div>
                    <h1 class="page-title"><?= e($titrePage) ?></h1>
                    <p class="page-subtitle">
                        Renseignez les informations bibliographiques de l'ouvrage.
                    </p>
                </div>
            </div>

            <div class="biblio-card biblio-card-narrow">
                <form method="post" action="<?= e($action) ?>" class="biblio-form" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                    <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">

                    <div class="biblio-form-grid">
                        <div class="biblio-field biblio-field-full">
                            <label for="livre-titre" class="auth-label">Titre</label>
                            <input
                                id="livre-titre"
                                type="text"
                                name="titre"
                                value="<?= e($donnees['titre'] ?? '') ?>"
                                placeholder="Ex. Les Misérables"
                                class="biblio-input<?= !empty($erreurs['titre']) ? ' has-error' : '' ?>"
                            >
                            <?php if (!empty($erreurs['titre'])) { ?>
                                <p class="auth-field-error"><?= e($erreurs['titre']) ?></p>
                            <?php } ?>
                        </div>

                        <div class="biblio-field">
                            <label for="livre-auteur" class="auth-label">Auteur</label>
                            <input
                                id="livre-auteur"
                                type="text"
                                name="auteur"
                                value="<?= e($donnees['auteur'] ?? '') ?>"
                                placeholder="Ex. Victor Hugo"
                                class="biblio-input<?= !empty($erreurs['auteur']) ? ' has-error' : '' ?>"
                            >
                            <?php if (!empty($erreurs['auteur'])) { ?>
                                <p class="auth-field-error"><?= e($erreurs['auteur']) ?></p>
                            <?php } ?>
                        </div>

                        <div class="biblio-field">
                            <label for="livre-categorie" class="auth-label">Catégorie</label>
                            <input
                                id="livre-categorie"
                                type="text"
                                name="categorie"
                                value="<?= e($donnees['categorie'] ?? '') ?>"
                                placeholder="Ex. Roman, Science-Fiction…"
                                class="biblio-input<?= !empty($erreurs['categorie']) ? ' has-error' : '' ?>"
                            >
                            <?php if (!empty($erreurs['categorie'])) { ?>
                                <p class="auth-field-error"><?= e($erreurs['categorie']) ?></p>
                            <?php } ?>
                        </div>

                        <div class="biblio-field">
                            <label for="livre-isbn" class="auth-label">ISBN</label>
                            <input
                                id="livre-isbn"
                                type="text"
                                name="isbn"
                                value="<?= e($donnees['isbn'] ?? '') ?>"
                                placeholder="Ex. 978-2-07-040922-8"
                                class="biblio-input<?= !empty($erreurs['isbn']) ? ' has-error' : '' ?>"
                            >
                            <?php if (!empty($erreurs['isbn'])) { ?>
                                <p class="auth-field-error"><?= e($erreurs['isbn']) ?></p>
                            <?php } ?>
                        </div>

                        <div class="biblio-field">
                            <label for="livre-annee" class="auth-label">Année de publication</label>
                            <input
                                id="livre-annee"
                                type="text"
                                name="annee"
                                value="<?= e((string) ($donnees['annee'] ?? '')) ?>"
                                placeholder="Ex. 1862"
                                class="biblio-input<?= !empty($erreurs['annee']) ? ' has-error' : '' ?>"
                            >
                            <?php if (!empty($erreurs['annee'])) { ?>
                                <p class="auth-field-error"><?= e($erreurs['annee']) ?></p>
                            <?php } ?>
                        </div>

                        <div class="biblio-field biblio-field-full">
                            <label for="livre-description" class="auth-label">Description</label>
                            <textarea
                                id="livre-description"
                                name="description"
                                placeholder="Résumé ou note éditoriale…"
                                class="biblio-textarea<?= !empty($erreurs['description']) ? ' has-error' : '' ?>"
                            ><?= e($donnees['description'] ?? '') ?></textarea>
                            <?php if (!empty($erreurs['description'])) { ?>
                                <p class="auth-field-error"><?= e($erreurs['description']) ?></p>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="biblio-form-actions">
                        <button type="submit" class="biblio-btn-primary">Enregistrer</button>
                        <a href="/livres" class="biblio-btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

<?php include __DIR__ . '/../partials/public_footer.php'; ?>

<?php
$pageCourante = 'inscription';
$titre = $titre ?? 'Inscription — Biblio';
$erreurs = $erreurs ?? [];
$donnees = $donnees ?? [];
$nbLivresCount = Livre::compter(Flight::db(), []);
$nbCategoriesCount = count(Livre::categories(Flight::db()));
include __DIR__ . '/../partials/public_header.php';
?>

    <main class="auth-section">
        <div class="container">
            <div class="auth-card is-reversed">
                <aside class="auth-visual-pane tone-amber" aria-label="Avantages de l'inscription">
                    <img src="/images/auth-inscription.jpg" alt="Jeune lecteur plongé dans un livre sur un banc en automne" class="auth-visual-bg pos-child">

                    <div class="auth-visual-top">
                        <span class="auth-pill">Inscription gratuite</span>
                        <div class="auth-book-thumb">
                            <img src="/images/auth-book.jpg" alt="Livre ouvert entouré de feuilles d'automne">
                        </div>
                    </div>

                    <div class="auth-visual-bottom">
                        <h2 class="auth-visual-heading">Rejoignez la communauté des lecteurs</h2>
                        <p class="auth-visual-copy">
                            Créez votre carte de lecteur en ligne et accédez à l'ensemble de nos collections littéraires et documentaires.
                        </p>
                        <div class="auth-visual-highlights">
                            <span><?= $nbLivresCount ?> livres</span>
                            <span>•</span>
                            <span><?= $nbCategoriesCount ?> catégories</span>
                            <span>•</span>
                            <span>Emprunt <?= DUREE_EMPRUNT_JOURS ?> jours</span>
                        </div>
                    </div>
                </aside>

                <div class="auth-form-pane">
                    <div class="auth-tabs" role="tablist" aria-label="Accès membre">
                        <a href="/connexion" class="auth-tab">Connexion</a>
                        <a href="/inscription" class="auth-tab is-active" aria-current="page">Inscription</a>
                    </div>

                    <div class="auth-eyebrow">Nouveau membre</div>
                    <h1 class="auth-title">Créer un compte lecteur</h1>
                    <p class="auth-subtitle">
                        Renseignez vos informations ci-dessous pour activer votre accès personnel.
                    </p>

                    <form method="post" action="/inscription" class="auth-form" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                        <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">

                        <div class="auth-field">
                            <label for="inscription-nom" class="auth-label">Nom complet</label>
                            <div class="auth-input-wrap">
                                <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                                <input
                                    id="inscription-nom"
                                    type="text"
                                    name="nom"
                                    value="<?= e($donnees['nom'] ?? '') ?>"
                                    placeholder="Camille Dupont"
                                    autocomplete="name"
                                    required
                                    class="auth-input<?= !empty($erreurs['nom']) ? ' has-error' : '' ?>"
                                >
                            </div>
                            <?php if (!empty($erreurs['nom'])) { ?>
                                <p class="auth-field-error"><?= e($erreurs['nom']) ?></p>
                            <?php } ?>
                        </div>

                        <div class="auth-field">
                            <label for="inscription-email" class="auth-label">Adresse email</label>
                            <div class="auth-input-wrap">
                                <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <input
                                    id="inscription-email"
                                    type="email"
                                    name="email"
                                    value="<?= e($donnees['email'] ?? '') ?>"
                                    placeholder="lecteur@exemple.fr"
                                    autocomplete="email"
                                    required
                                    class="auth-input<?= !empty($erreurs['email']) ? ' has-error' : '' ?>"
                                >
                            </div>
                            <?php if (!empty($erreurs['email'])) { ?>
                                <p class="auth-field-error"><?= e($erreurs['email']) ?></p>
                            <?php } ?>
                        </div>

                        <div class="auth-field">
                            <label for="inscription-mdp" class="auth-label">Mot de passe</label>
                            <div class="auth-input-wrap">
                                <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                                <input
                                    id="inscription-mdp"
                                    type="password"
                                    name="mot_de_passe"
                                    placeholder="8 caractères minimum"
                                    autocomplete="new-password"
                                    required
                                    class="auth-input<?= !empty($erreurs['mot_de_passe']) ? ' has-error' : '' ?>"
                                >
                                <button type="button" class="auth-eye-btn" data-toggle-password="inscription-mdp" aria-label="Afficher le mot de passe" aria-pressed="false">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            <?php if (!empty($erreurs['mot_de_passe'])) { ?>
                                <p class="auth-field-error"><?= e($erreurs['mot_de_passe']) ?></p>
                            <?php } else { ?>
                                <span class="auth-hint">Minimum 8 caractères.</span>
                            <?php } ?>
                        </div>

                        <div class="auth-field">
                            <label for="inscription-conf" class="auth-label">Confirmer le mot de passe</label>
                            <div class="auth-input-wrap">
                                <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                </svg>
                                <input
                                    id="inscription-conf"
                                    type="password"
                                    name="confirmation"
                                    placeholder="Répétez votre mot de passe"
                                    autocomplete="new-password"
                                    required
                                    class="auth-input<?= !empty($erreurs['confirmation']) ? ' has-error' : '' ?>"
                                >
                                <button type="button" class="auth-eye-btn" data-toggle-password="inscription-conf" aria-label="Afficher la confirmation" aria-pressed="false">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            <?php if (!empty($erreurs['confirmation'])) { ?>
                                <p class="auth-field-error"><?= e($erreurs['confirmation']) ?></p>
                            <?php } ?>
                        </div>

                        <button type="submit" class="auth-submit-btn">S'inscrire</button>
                    </form>

                    <div class="auth-switch-footer">
                        <span>Vous avez déjà un compte lecteur ?</span>
                        <a href="/connexion" class="auth-switch-link">Se connecter →</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php include __DIR__ . '/../partials/public_footer.php'; ?>

<?php
$pageCourante = 'connexion';
$titre = $titre ?? 'Connexion — Biblio';
$nbLivresCount = Livre::compter(Flight::db(), []);
$nbCategoriesCount = count(Livre::categories(Flight::db()));
$emailSaisi = $_POST['email'] ?? '';
include __DIR__ . '/../partials/public_header.php';
?>

    <main class="auth-section">
        <div class="container">
            <div class="auth-card">
                <div class="auth-form-pane">
                    <div class="auth-tabs" role="tablist" aria-label="Accès membre">
                        <a href="/connexion" class="auth-tab is-active" aria-current="page">Connexion</a>
                        <a href="/inscription" class="auth-tab">Inscription</a>
                    </div>

                    <div class="auth-eyebrow">Espace lecteur</div>
                    <h1 class="auth-title">Connexion à votre espace</h1>
                    <p class="auth-subtitle">
                        Retrouvez vos lectures en cours, votre profil et explorez tout le catalogue.
                    </p>

                    <?php if (!empty($erreur)) { ?>
                        <div class="auth-alert" role="alert"><?= e($erreur) ?></div>
                    <?php } ?>

                    <form method="post" action="/connexion" class="auth-form" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                        <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">

                        <div class="auth-field">
                            <label for="connexion-email" class="auth-label">Adresse email</label>
                            <div class="auth-input-wrap">
                                <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <input
                                    id="connexion-email"
                                    type="email"
                                    name="email"
                                    value="<?= e($emailSaisi) ?>"
                                    placeholder="lecteur@exemple.fr"
                                    autocomplete="email"
                                    required
                                    class="auth-input<?= !empty($erreur) ? ' has-error' : '' ?>"
                                >
                            </div>
                        </div>

                        <div class="auth-field">
                            <div class="auth-label-row">
                                <label for="connexion-mdp" class="auth-label">Mot de passe</label>
                                <a href="/mot-de-passe-oublie" class="auth-forgot-link">Mot de passe oublié ?</a>
                            </div>
                            <div class="auth-input-wrap">
                                <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                                <input
                                    id="connexion-mdp"
                                    type="password"
                                    name="mot_de_passe"
                                    placeholder="••••••••"
                                    autocomplete="current-password"
                                    required
                                    class="auth-input<?= !empty($erreur) ? ' has-error' : '' ?>"
                                >
                                <button type="button" class="auth-eye-btn" data-toggle-password="connexion-mdp" aria-label="Afficher le mot de passe" aria-pressed="false">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="auth-submit-btn">Se connecter</button>
                    </form>

                    <div class="auth-switch-footer">
                        <span>Pas encore inscrit à la bibliothèque ?</span>
                        <a href="/inscription" class="auth-switch-link">Créer un compte →</a>
                    </div>
                </div>

                <aside class="auth-visual-pane tone-crimson" aria-label="Présentation de la bibliothèque">
                    <img src="/images/auth-connexion.jpg" alt="Lectrice tenant un livre rouge dans une bibliothèque chaleureuse" class="auth-visual-bg pos-reader">

                    <div class="auth-visual-top">
                        <span class="auth-pill">Portail Biblio</span>
                        <div class="auth-book-thumb">
                            <img src="/images/auth-book.jpg" alt="Livre ouvert entouré de feuilles d'automne">
                        </div>
                    </div>

                    <div class="auth-visual-bottom">
                        <h2 class="auth-visual-heading">Un instant pour reprendre votre lecture</h2>
                        <p class="auth-visual-copy">
                            Consultez nos rayons littéraires, suivez vos retours et découvrez les dernières nouveautés de la saison.
                        </p>
                        <div class="auth-visual-highlights">
                            <span><?= $nbLivresCount ?> ouvrages</span>
                            <span>•</span>
                            <span><?= $nbCategoriesCount ?> genres</span>
                            <span>•</span>
                            <span><?= DUREE_EMPRUNT_JOURS ?> jours d'emprunt</span>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>

<?php include __DIR__ . '/../partials/public_footer.php'; ?>

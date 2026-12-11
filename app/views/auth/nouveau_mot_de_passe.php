    <main class="auth-section">
        <div class="container">
            <div class="auth-card is-reversed">
                <aside class="auth-visual-pane tone-crimson" aria-label="Sécurité du compte">
                    <img src="/images/auth-inscription.jpg" alt="Jeune lecteur plongé dans un livre sur un banc en automne" class="auth-visual-bg pos-child">

                    <div class="auth-visual-top">
                        <span class="auth-pill">Réinitialisation</span>
                        <div class="auth-book-thumb">
                            <img src="/images/auth-book.jpg" alt="Livre ouvert entouré de feuilles d'automne">
                        </div>
                    </div>

                    <div class="auth-visual-bottom">
                        <h2 class="auth-visual-heading">Choisissez un nouveau mot de passe robuste</h2>
                        <p class="auth-visual-copy">
                            Utilisez au moins 8 caractères pour protéger votre carte de lecteur, vos emprunts et vos informations personnelles.
                        </p>
                    </div>
                </aside>

                <div class="auth-form-pane">
                    <div class="auth-eyebrow">Sécurité du compte</div>
                    <h1 class="auth-title">Nouveau mot de passe</h1>
                    <p class="auth-subtitle">
                        Définissez votre nouveau mot de passe ci-dessous pour réactiver l'accès à votre compte.
                    </p>

                    <form method="post" action="/reinitialisation/<?= e($jeton) ?>" class="auth-form" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                        <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">

                        <div class="auth-field">
                            <label for="reset-mdp" class="auth-label">Nouveau mot de passe</label>
                            <div class="auth-input-wrap">
                                <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                                <input
                                    id="reset-mdp"
                                    type="password"
                                    name="mot_de_passe"
                                    placeholder="8 caractères minimum"
                                    autocomplete="new-password"
                                    required
                                    class="auth-input<?= !empty($erreurs['mot_de_passe']) ? ' has-error' : '' ?>"
                                >
                                <button type="button" class="auth-eye-btn" data-toggle-password="reset-mdp" aria-label="Afficher le mot de passe" aria-pressed="false">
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
                            <label for="reset-conf" class="auth-label">Confirmation</label>
                            <div class="auth-input-wrap">
                                <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                </svg>
                                <input
                                    id="reset-conf"
                                    type="password"
                                    name="confirmation"
                                    placeholder="Répétez le mot de passe"
                                    autocomplete="new-password"
                                    required
                                    class="auth-input<?= !empty($erreurs['confirmation']) ? ' has-error' : '' ?>"
                                >
                                <button type="button" class="auth-eye-btn" data-toggle-password="reset-conf" aria-label="Afficher la confirmation" aria-pressed="false">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            <?php if (!empty($erreurs['confirmation'])) { ?>
                                <p class="auth-field-error"><?= e($erreurs['confirmation']) ?></p>
                            <?php } ?>
                        </div>

                        <button type="submit" class="auth-submit-btn">Changer le mot de passe</button>
                    </form>

                    <div class="auth-switch-footer">
                        <span>Accès retrouvé ?</span>
                        <a href="/connexion" class="auth-switch-link">Retour à la connexion →</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

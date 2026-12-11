    <main class="auth-section">
        <div class="container">
            <div class="auth-card">
                <div class="auth-form-pane">
                    <div class="auth-tabs" role="tablist" aria-label="Accès membre">
                        <a href="/connexion" class="auth-tab">Connexion</a>
                        <a href="/inscription" class="auth-tab">Inscription</a>
                    </div>

                    <div class="auth-eyebrow">Récupération d'accès</div>
                    <h1 class="auth-title">Mot de passe oublié</h1>
                    <p class="auth-subtitle">
                        Saisissez l'adresse email associée à votre compte lecteur pour recevoir un lien de réinitialisation.
                    </p>

                    <?php if (!empty($message)) { ?>
                        <div class="biblio-info-alert" role="status"><?= e($message) ?></div>
                    <?php } ?>

                    <form method="post" action="/mot-de-passe-oublie" class="auth-form" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                        <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">

                        <div class="auth-field">
                            <label for="oubli-email" class="auth-label">Adresse email</label>
                            <div class="auth-input-wrap">
                                <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <input
                                    id="oubli-email"
                                    type="email"
                                    name="email"
                                    placeholder="lecteur@exemple.fr"
                                    autocomplete="email"
                                    required
                                    class="auth-input"
                                >
                            </div>
                        </div>

                        <button type="submit" class="auth-submit-btn">Envoyer le lien</button>
                    </form>

                    <div class="auth-switch-footer">
                        <span>Vous retrouvez votre mot de passe ?</span>
                        <a href="/connexion" class="auth-switch-link">Retour à la connexion →</a>
                    </div>
                </div>

                <aside class="auth-visual-pane tone-amber" aria-label="Aide à la connexion">
                    <img src="/images/auth-connexion.jpg" alt="Lectrice tenant un livre rouge dans une bibliothèque chaleureuse" class="auth-visual-bg pos-reader">

                    <div class="auth-visual-top">
                        <span class="auth-pill">Accès sécurisé</span>
                        <div class="auth-book-thumb">
                            <img src="/images/auth-book.jpg" alt="Livre ouvert entouré de feuilles d'automne">
                        </div>
                    </div>

                    <div class="auth-visual-bottom">
                        <h2 class="auth-visual-heading">Retrouvez votre espace lecteur en quelques instants</h2>
                        <p class="auth-visual-copy">
                            Pour votre sécurité, le lien envoyé par email reste valable pendant 30 minutes et n'est utilisable qu'une seule fois.
                        </p>
                    </div>
                </aside>
            </div>
        </div>
    </main>

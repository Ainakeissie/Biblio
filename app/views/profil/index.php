<?php
$erreurs = $erreurs ?? [];
$erreursMdp = $erreursMdp ?? [];
$donnees = $donnees ?? [];
$roleUtilisateur = $user->role ?? ($_SESSION['role'] ?? 'membre');
$emailVerifie = !empty($user->email_verifie_le);
?>
    <main class="page-section">
        <div class="container">
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Espace membre</div>
                    <h1 class="page-title">Mon profil</h1>
                    <p class="page-subtitle">
                        Gérez vos coordonnées de lecteur et la sécurité de votre compte Biblio.
                    </p>
                </div>
                <div class="page-actions">
                    <span class="biblio-pill is-accent">Rôle : <?= e($roleUtilisateur) ?></span>
                    <?php if ($emailVerifie) { ?>
                        <span class="biblio-pill is-success">Email vérifié</span>
                    <?php } else { ?>
                        <span class="biblio-pill is-warning">Email non vérifié</span>
                    <?php } ?>
                </div>
            </div>

            <div class="profile-grid">
                <section class="biblio-card" aria-labelledby="profil-infos-titre">
                    <div class="biblio-card-header">
                        <h2 id="profil-infos-titre" class="biblio-card-title">Mes informations</h2>
                    </div>

                    <form method="post" action="/profil" class="biblio-form" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                        <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">

                        <div class="biblio-field">
                            <label for="profil-nom" class="auth-label">Nom complet</label>
                            <div class="auth-input-wrap">
                                <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                                <input
                                    id="profil-nom"
                                    type="text"
                                    name="nom"
                                    value="<?= e($donnees['nom'] ?? '') ?>"
                                    required
                                    class="auth-input<?= !empty($erreurs['nom']) ? ' has-error' : '' ?>"
                                >
                            </div>
                            <?php if (!empty($erreurs['nom'])) { ?>
                                <p class="auth-field-error"><?= e($erreurs['nom']) ?></p>
                            <?php } ?>
                        </div>

                        <div class="biblio-field">
                            <label for="profil-email" class="auth-label">Adresse email</label>
                            <div class="auth-input-wrap">
                                <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <input
                                    id="profil-email"
                                    type="email"
                                    name="email"
                                    value="<?= e($donnees['email'] ?? '') ?>"
                                    required
                                    class="auth-input<?= !empty($erreurs['email']) ? ' has-error' : '' ?>"
                                >
                            </div>
                            <?php if (!empty($erreurs['email'])) { ?>
                                <p class="auth-field-error"><?= e($erreurs['email']) ?></p>
                            <?php } ?>
                        </div>

                        <div class="biblio-form-actions">
                            <button type="submit" class="biblio-btn-primary">Enregistrer</button>
                        </div>
                    </form>
                </section>

                <section class="biblio-card" aria-labelledby="profil-mdp-titre">
                    <div class="biblio-card-header">
                        <h2 id="profil-mdp-titre" class="biblio-card-title">Changer mon mot de passe</h2>
                    </div>

                    <form method="post" action="/profil/mot-de-passe" class="biblio-form" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                        <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">

                        <div class="biblio-field">
                            <label for="profil-ancien" class="auth-label">Ancien mot de passe</label>
                            <div class="auth-input-wrap">
                                <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                                <input
                                    id="profil-ancien"
                                    type="password"
                                    name="ancien"
                                    autocomplete="current-password"
                                    required
                                    class="auth-input<?= !empty($erreursMdp['ancien']) ? ' has-error' : '' ?>"
                                >
                                <button type="button" class="auth-eye-btn" data-toggle-password="profil-ancien" aria-label="Afficher l'ancien mot de passe" aria-pressed="false">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            <?php if (!empty($erreursMdp['ancien'])) { ?>
                                <p class="auth-field-error"><?= e($erreursMdp['ancien']) ?></p>
                            <?php } ?>
                        </div>

                        <div class="biblio-field">
                            <label for="profil-nouveau" class="auth-label">Nouveau mot de passe</label>
                            <div class="auth-input-wrap">
                                <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                                <input
                                    id="profil-nouveau"
                                    type="password"
                                    name="nouveau"
                                    autocomplete="new-password"
                                    required
                                    class="auth-input<?= !empty($erreursMdp['nouveau']) ? ' has-error' : '' ?>"
                                >
                                <button type="button" class="auth-eye-btn" data-toggle-password="profil-nouveau" aria-label="Afficher le nouveau mot de passe" aria-pressed="false">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            <?php if (!empty($erreursMdp['nouveau'])) { ?>
                                <p class="auth-field-error"><?= e($erreursMdp['nouveau']) ?></p>
                            <?php } else { ?>
                                <span class="auth-hint">Minimum 8 caractères.</span>
                            <?php } ?>
                        </div>

                        <div class="biblio-field">
                            <label for="profil-confirmation" class="auth-label">Confirmation</label>
                            <div class="auth-input-wrap">
                                <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                </svg>
                                <input
                                    id="profil-confirmation"
                                    type="password"
                                    name="confirmation"
                                    autocomplete="new-password"
                                    required
                                    class="auth-input<?= !empty($erreursMdp['confirmation']) ? ' has-error' : '' ?>"
                                >
                                <button type="button" class="auth-eye-btn" data-toggle-password="profil-confirmation" aria-label="Afficher la confirmation" aria-pressed="false">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            <?php if (!empty($erreursMdp['confirmation'])) { ?>
                                <p class="auth-field-error"><?= e($erreursMdp['confirmation']) ?></p>
                            <?php } ?>
                        </div>

                        <div class="biblio-form-actions">
                            <button type="submit" class="biblio-btn-primary">Changer le mot de passe</button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </main>

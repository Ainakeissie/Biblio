<?php
$nbLivresBadge = isset($nbLivres) ? (int) $nbLivres : Livre::compter(Flight::db(), []);
$estConnecte = idConnecte() !== null;
$messageFlash = lireFlash();
$pageCourante = $pageCourante ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titre ?? 'Biblio — Bibliothèque en ligne') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/landing.css">
</head>
<body>

    <header class="site-header">
        <div class="container header-inner">
            <a href="/" class="brand-logo" aria-label="Accueil Biblio">
                <svg class="brand-icon" viewBox="0 0 36 30" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M18 6.5C14.2 3.8 8.4 3.2 3 4.8V24.5C8.4 22.8 14.2 23.4 18 26.2C21.8 23.4 27.6 22.8 33 24.5V4.8C27.6 3.2 21.8 3.8 18 6.5Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>
                    <path d="M18 6.5V26.2" stroke="currentColor" stroke-width="2"/>
                    <path d="M7.5 9.8C10.4 9.3 13.1 9.6 15 10.6M7.5 14.3C10.4 13.8 13.1 14.1 15 15.1M28.5 9.8C25.6 9.3 22.9 9.6 21 10.6M28.5 14.3C25.6 13.8 22.9 14.1 21 15.1" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
                <span class="brand-text">
                    <span class="brand-name">Biblio</span>
                    <span class="brand-sub">Bibliothèque en ligne</span>
                </span>
            </a>

            <nav class="main-nav" aria-label="Navigation principale">
                <a href="/#catalogue" class="nav-link">Catalogue</a>
                <a href="/#nouveautes" class="nav-link">Nouveautés</a>
                <a href="/#chiffres" class="nav-link">En chiffres</a>
                <?php if (!$estConnecte) { ?>
                    <a href="/connexion" class="nav-link<?= $pageCourante === 'connexion' ? ' is-current' : '' ?>">Connexion</a>
                    <a href="/inscription" class="nav-link<?= $pageCourante === 'inscription' ? ' is-current' : '' ?>">Inscription</a>
                <?php } else { ?>
                    <a href="/livres" class="nav-link">Tous les livres</a>
                <?php } ?>

                <div class="nav-more-wrap">
                    <button type="button" class="nav-more-btn" id="navMoreBtn" aria-expanded="false" aria-label="Plus d'options">•••</button>
                    <div class="nav-dropdown" id="navDropdown">
                        <a href="/">Accueil</a>
                        <a href="/livres">Tous les livres</a>
                        <?php if (!$estConnecte) { ?>
                            <a href="/connexion">Connexion</a>
                            <a href="/inscription">Créer un compte</a>
                            <a href="/mot-de-passe-oublie">Mot de passe oublié</a>
                        <?php } else { ?>
                            <a href="/profil">Mon profil</a>
                            <?php if (estGestionnaire()) { ?>
                                <a href="/livres/ajouter">Ajouter un livre</a>
                                <a href="/emprunts/nouveau">Nouvel emprunt</a>
                                <a href="/livres/corbeille">Corbeille</a>
                            <?php } ?>
                            <?php if (estAdmin()) { ?>
                                <a href="/admin/utilisateurs">Administration</a>
                                <a href="/admin/journal">Journal des actions</a>
                            <?php } ?>
                            <form method="post" action="/deconnexion" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                                <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">
                                <button type="submit">Déconnexion</button>
                            </form>
                        <?php } ?>
                    </div>
                </div>
            </nav>

            <div class="header-actions">
                <a href="<?= $estConnecte ? '/profil' : '/connexion' ?>" class="icon-square-btn" title="<?= $estConnecte ? 'Mon profil' : 'Connexion' ?>" aria-label="<?= $estConnecte ? 'Mon profil' : 'Connexion' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </a>
                <a href="/#catalogue" class="icon-square-btn" title="Explorer le catalogue" aria-label="Explorer le catalogue">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                    <span class="icon-badge"><?= $nbLivresBadge ?></span>
                </a>
            </div>
        </div>
    </header>

    <?php if ($messageFlash) { ?>
        <div class="container">
            <div class="landing-flash<?= ($messageFlash['type'] ?? '') === 'erreur' ? ' is-error' : '' ?>">
                <?= e($messageFlash['message']) ?>
            </div>
        </div>
    <?php } ?>

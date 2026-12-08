<?php
$livresNouveautes = $livresNouveautes ?? [];
$livresCatalogue = $livresCatalogue ?? [];
$categories = $categories ?? [];
$nbLivres = (int) ($nbLivres ?? count($livresCatalogue));
$nbCategories = (int) ($nbCategories ?? count($categories));
$nbEmprunts = (int) ($nbEmprunts ?? 0);
$nbMembres = (int) ($nbMembres ?? 0);

$filtresNouveautes = [];
foreach ($livresNouveautes as $livre) {
    if (!empty($livre->categorie) && !in_array($livre->categorie, $filtresNouveautes, true)) {
        $filtresNouveautes[] = $livre->categorie;
        if (count($filtresNouveautes) >= 5) {
            break;
        }
    }
}

$filtresCatalogue = array_slice($categories, 0, 7);

$mapperLivre = static function ($livre): array {
    return [
        'id' => (int) $livre->id,
        'titre' => (string) $livre->titre,
        'auteur' => (string) $livre->auteur,
        'categorie' => (string) ($livre->categorie ?? 'Général'),
        'annee' => $livre->annee !== null ? (int) $livre->annee : null,
        'theme' => ((int) $livre->id) % 8,
    ];
};

$jsonNouveautes = array_map($mapperLivre, $livresNouveautes);
$jsonCatalogue = array_map($mapperLivre, $livresCatalogue);
$messageFlash = lireFlash();
$estConnecte = idConnecte() !== null;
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
                <a href="#catalogue" class="nav-link">Catalogue</a>
                <a href="#nouveautes" class="nav-link">Nouveautés</a>
                <a href="#chiffres" class="nav-link">En chiffres</a>
                <a href="/livres" class="nav-link">Tous les livres</a>

                <div class="nav-more-wrap">
                    <button type="button" class="nav-more-btn" id="navMoreBtn" aria-expanded="false" aria-label="Plus d'options">•••</button>
                    <div class="nav-dropdown" id="navDropdown">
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
                            <?php } ?>
                            <form method="post" action="/deconnexion">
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
                <a href="#catalogue" class="icon-square-btn" title="Explorer le catalogue" aria-label="Explorer le catalogue">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                    <span class="icon-badge"><?= $nbLivres ?></span>
                </a>
            </div>
        </div>
    </header>

    <?php if ($messageFlash) { ?>
        <div class="container">
            <div class="landing-flash"><?= e($messageFlash['message']) ?></div>
        </div>
    <?php } ?>

    <main>
        <!-- HERO SECTION -->
        <section class="hero-section">
            <div class="container hero-grid">
                <div>
                    <h1 class="hero-title">
                        Biblio — votre portail<br>
                        de lecture et de savoir<br>
                        accessible à tous
                    </h1>
                    <p class="hero-subtitle">
                        Découvrez nos <?= $nbLivres ?> ouvrages classés en <?= $nbCategories ?> catégories et profitez de <?= DUREE_EMPRUNT_JOURS ?> jours d'emprunt gratuit !
                    </p>
                    <a href="#catalogue" class="hero-cta">Voir le catalogue</a>
                </div>
                <div class="hero-visual">
                    <img src="/images/hero-book.png" alt="Livre ouvert entouré de feuilles d'automne">
                </div>
            </div>
        </section>

        <!-- SECTION NOUVEAUTÉS -->
        <section class="shelf-section" id="nouveautes">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Nouveautés</h2>
                    <div class="filter-tabs" id="nouveautesTabs" role="tablist" aria-label="Filtrer les nouveautés">
                        <button type="button" class="filter-tab is-active" data-filter="all">Tous</button>
                        <?php foreach ($filtresNouveautes as $cat) { ?>
                            <button type="button" class="filter-tab" data-filter="<?= e($cat) ?>"><?= e($cat) ?></button>
                        <?php } ?>
                    </div>
                </div>

                <div class="shelf-wrapper">
                    <button type="button" class="shelf-arrow prev" id="nouveautesPrev" aria-label="Livres précédents">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>

                    <div class="books-grid" id="nouveautesGrid">
                        <?php foreach (array_slice($jsonNouveautes, 0, 4) as $item) { ?>
                            <article class="book-card">
                                <div class="book-cover-stage">
                                    <div class="book-3d cover-theme-<?= (int) $item['theme'] ?>">
                                        <div class="book-3d-front">
                                            <span class="book-cover-cat"><?= e($item['categorie']) ?></span>
                                            <span class="book-cover-title"><?= e($item['titre']) ?></span>
                                            <span class="book-cover-author"><?= e($item['auteur']) ?></span>
                                        </div>
                                        <div class="book-3d-pages" aria-hidden="true"></div>
                                    </div>
                                </div>
                                <div class="book-meta-accent">
                                    <?= e($item['categorie']) ?><?= $item['annee'] !== null ? ' • ' . (int) $item['annee'] : '' ?>
                                </div>
                                <h3 class="book-card-title">
                                    <a href="/livres/<?= (int) $item['id'] ?>"><?= e($item['titre']) ?></a>
                                </h3>
                                <p class="book-card-author"><?= e($item['auteur']) ?></p>
                                <div class="book-card-actions">
                                    <a href="/livres/<?= (int) $item['id'] ?>" class="btn-details">Détails</a>
                                    <button type="button" class="btn-fav" data-book-id="<?= (int) $item['id'] ?>" aria-label="Ajouter aux favoris">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                    </button>
                                    <a href="/livres/<?= (int) $item['id'] ?>" class="btn-quick" title="Consulter la fiche" aria-label="Consulter la fiche">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                    </a>
                                </div>
                            </article>
                        <?php } ?>
                    </div>

                    <button type="button" class="shelf-arrow next" id="nouveautesNext" aria-label="Livres suivants">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                </div>

                <div class="shelf-progress" id="nouveautesProgress" aria-hidden="true">
                    <div class="shelf-progress-thumb" id="nouveautesThumb"></div>
                </div>
            </div>
        </section>

        <!-- PROMO BANNERS -->
        <section class="promo-section">
            <div class="container promo-grid">
                <a href="#catalogue" class="promo-card promo-amber" data-jump-category="Jeunesse">
                    <svg class="promo-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="4" y1="12" x2="20" y2="12"/><polyline points="14 6 20 12 14 18"/>
                    </svg>
                    <img src="/images/promo-youth.png" alt="Enfant lisant un livre en plein air">
                    <div class="promo-content">
                        <h3>Découvrez nos récits Jeunesse, Contes et Classiques !</h3>
                        <p>Explorez <?= $nbCategories ?> univers littéraires sélectionnés pour tous les lecteurs</p>
                    </div>
                </a>

                <a href="<?= $estConnecte ? '/profil' : '/inscription' ?>" class="promo-card promo-crimson">
                    <svg class="promo-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="4" y1="12" x2="20" y2="12"/><polyline points="14 6 20 12 14 18"/>
                    </svg>
                    <img src="/images/promo-gift.png" alt="Lectrice tenant un livre rouge">
                    <div class="promo-content">
                        <h3>Empruntez vos lectures pendant <?= DUREE_EMPRUNT_JOURS ?> jours gratuitement !</h3>
                        <p><?= $estConnecte ? 'Accédez à votre espace membre' : 'Créez votre compte lecteur en quelques instants' ?></p>
                    </div>
                </a>
            </div>
        </section>

        <!-- SECTION CATALOGUE -->
        <section class="shelf-section" id="catalogue">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Catalogue</h2>
                    <div class="filter-tabs" id="catalogueTabs" role="tablist" aria-label="Filtrer le catalogue">
                        <button type="button" class="filter-tab is-active" data-filter="all">Tous</button>
                        <?php foreach ($filtresCatalogue as $cat) { ?>
                            <button type="button" class="filter-tab" data-filter="<?= e($cat) ?>"><?= e($cat) ?></button>
                        <?php } ?>
                    </div>
                    <div class="catalog-search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input type="search" id="catalogueSearch" placeholder="Rechercher dans le catalogue" aria-label="Rechercher dans le catalogue">
                    </div>
                </div>

                <div class="shelf-wrapper">
                    <button type="button" class="shelf-arrow prev" id="cataloguePrev" aria-label="Page précédente">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>

                    <div class="books-grid" id="catalogueGrid">
                        <?php foreach (array_slice($jsonCatalogue, 0, 8) as $item) { ?>
                            <article class="book-card">
                                <div class="book-cover-stage">
                                    <div class="book-3d cover-theme-<?= (int) $item['theme'] ?>">
                                        <div class="book-3d-front">
                                            <span class="book-cover-cat"><?= e($item['categorie']) ?></span>
                                            <span class="book-cover-title"><?= e($item['titre']) ?></span>
                                            <span class="book-cover-author"><?= e($item['auteur']) ?></span>
                                        </div>
                                        <div class="book-3d-pages" aria-hidden="true"></div>
                                    </div>
                                </div>
                                <div class="book-meta-accent">
                                    <?= e($item['categorie']) ?><?= $item['annee'] !== null ? ' • ' . (int) $item['annee'] : '' ?>
                                </div>
                                <h3 class="book-card-title">
                                    <a href="/livres/<?= (int) $item['id'] ?>"><?= e($item['titre']) ?></a>
                                </h3>
                                <p class="book-card-author"><?= e($item['auteur']) ?></p>
                                <div class="book-card-actions">
                                    <a href="/livres/<?= (int) $item['id'] ?>" class="btn-details">Détails</a>
                                    <button type="button" class="btn-fav" data-book-id="<?= (int) $item['id'] ?>" aria-label="Ajouter aux favoris">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                    </button>
                                    <a href="/livres/<?= (int) $item['id'] ?>" class="btn-quick" title="Consulter la fiche" aria-label="Consulter la fiche">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                    </a>
                                </div>
                            </article>
                        <?php } ?>
                    </div>

                    <button type="button" class="shelf-arrow next" id="catalogueNext" aria-label="Page suivante">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                </div>

                <div class="shelf-progress" id="catalogueProgress" aria-hidden="true">
                    <div class="shelf-progress-thumb" id="catalogueThumb"></div>
                </div>
            </div>
        </section>

        <!-- SECTION EN CHIFFRES -->
        <section class="stats-section" id="chiffres">
            <div class="container">
                <h2 class="section-title">La bibliothèque en chiffres :</h2>
                <div class="stats-grid">
                    <div class="stat-item">
                        <span class="stat-number"><?= $nbLivres ?></span>
                        <span class="stat-label">ouvrages référencés au catalogue</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?= $nbCategories ?></span>
                        <span class="stat-label">genres et thématiques littéraires</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?= DUREE_EMPRUNT_JOURS ?></span>
                        <span class="stat-label">jours d'emprunt pour chaque lecture</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?= $nbMembres > 0 ? $nbMembres : '100%' ?></span>
                        <span class="stat-label"><?= $nbMembres > 0 ? 'lecteurs inscrits sur le portail' : 'accès en ligne libre et rapide' ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?= $nbEmprunts > 0 ? $nbEmprunts : '24/7' ?></span>
                        <span class="stat-label"><?= $nbEmprunts > 0 ? 'emprunts déjà enregistrés' : 'consultation continue du fonds' ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">1</span>
                        <span class="stat-label">clic pour consulter chaque fiche</span>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container header-inner">
            <a href="/" class="brand-logo">
                <svg class="brand-icon" viewBox="0 0 36 30" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M18 6.5C14.2 3.8 8.4 3.2 3 4.8V24.5C8.4 22.8 14.2 23.4 18 26.2C21.8 23.4 27.6 22.8 33 24.5V4.8C27.6 3.2 21.8 3.8 18 6.5Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>
                    <path d="M18 6.5V26.2" stroke="currentColor" stroke-width="2"/>
                </svg>
                <span class="brand-text">
                    <span class="brand-name">Biblio</span>
                    <span class="brand-sub">Bibliothèque en ligne</span>
                </span>
            </a>

            <nav class="main-nav" aria-label="Navigation pied de page">
                <a href="#catalogue" class="nav-link">Catalogue</a>
                <a href="#nouveautes" class="nav-link">Nouveautés</a>
                <a href="#chiffres" class="nav-link">En chiffres</a>
                <a href="<?= $estConnecte ? '/profil' : '/connexion' ?>" class="nav-link"><?= $estConnecte ? 'Mon profil' : 'Connexion' ?></a>
                <a href="/livres" class="nav-link">Tous les livres</a>
            </nav>

            <div class="header-actions">
                <a href="<?= $estConnecte ? '/profil' : '/connexion' ?>" class="icon-square-btn" aria-label="Espace membre">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </a>
                <a href="#catalogue" class="icon-square-btn" aria-label="Catalogue">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                    <span class="icon-badge"><?= $nbLivres ?></span>
                </a>
            </div>
        </div>
    </footer>
    <div class="footer-bottom-bar">
        © <?= date('Y') ?> Biblio — Application de gestion de bibliothèque
    </div>

    <script id="landing-data" type="application/json"><?= json_encode([
        'nouveautes' => $jsonNouveautes,
        'catalogue' => $jsonCatalogue,
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>

    <script>
    (function () {
        const dataEl = document.getElementById('landing-data');
        if (!dataEl) return;
        const payload = JSON.parse(dataEl.textContent || '{}');
        const favorites = new Set(JSON.parse(localStorage.getItem('biblio_favs') || '[]'));

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function renderCard(book) {
            const isLiked = favorites.has(book.id);
            const meta = escapeHtml(book.categorie) + (book.annee !== null ? ' • ' + book.annee : '');
            return `
                <article class="book-card">
                    <div class="book-cover-stage">
                        <div class="book-3d cover-theme-${book.theme}">
                            <div class="book-3d-front">
                                <span class="book-cover-cat">${escapeHtml(book.categorie)}</span>
                                <span class="book-cover-title">${escapeHtml(book.titre)}</span>
                                <span class="book-cover-author">${escapeHtml(book.auteur)}</span>
                            </div>
                            <div class="book-3d-pages" aria-hidden="true"></div>
                        </div>
                    </div>
                    <div class="book-meta-accent">${meta}</div>
                    <h3 class="book-card-title">
                        <a href="/livres/${book.id}">${escapeHtml(book.titre)}</a>
                    </h3>
                    <p class="book-card-author">${escapeHtml(book.auteur)}</p>
                    <div class="book-card-actions">
                        <a href="/livres/${book.id}" class="btn-details">Détails</a>
                        <button type="button" class="btn-fav${isLiked ? ' is-liked' : ''}" data-book-id="${book.id}" aria-label="Ajouter aux favoris">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        </button>
                        <a href="/livres/${book.id}" class="btn-quick" title="Consulter la fiche" aria-label="Consulter la fiche">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        </a>
                    </div>
                </article>
            `;
        }

        function createShelfController(config) {
            let activeFilter = 'all';
            let searchQuery = '';
            let page = 0;

            const grid = document.getElementById(config.gridId);
            const tabs = document.getElementById(config.tabsId);
            const prevBtn = document.getElementById(config.prevId);
            const nextBtn = document.getElementById(config.nextId);
            const thumb = document.getElementById(config.thumbId);
            const progress = document.getElementById(config.progressId);
            const searchInput = config.searchId ? document.getElementById(config.searchId) : null;

            function filteredItems() {
                return config.items.filter(function (book) {
                    const matchCat = activeFilter === 'all' || book.categorie === activeFilter;
                    const q = searchQuery.trim().toLowerCase();
                    const matchQuery = !q || book.titre.toLowerCase().includes(q) || book.auteur.toLowerCase().includes(q) || book.categorie.toLowerCase().includes(q);
                    return matchCat && matchQuery;
                });
            }

            function render() {
                const list = filteredItems();
                const totalPages = Math.max(1, Math.ceil(list.length / config.perPage));
                if (page >= totalPages) page = totalPages - 1;
                const slice = list.slice(page * config.perPage, (page + 1) * config.perPage);

                if (slice.length === 0) {
                    grid.innerHTML = '<div class="empty-shelf">Aucun ouvrage ne correspond à votre sélection.</div>';
                } else {
                    grid.innerHTML = slice.map(renderCard).join('');
                }

                prevBtn.disabled = page <= 0;
                nextBtn.disabled = page >= totalPages - 1;

                const thumbWidth = 100 / totalPages;
                thumb.style.width = thumbWidth + '%';
                thumb.style.left = (page * thumbWidth) + '%';
            }

            tabs.addEventListener('click', function (e) {
                const btn = e.target.closest('.filter-tab');
                if (!btn) return;
                tabs.querySelectorAll('.filter-tab').forEach(function (t) { t.classList.remove('is-active'); });
                btn.classList.add('is-active');
                activeFilter = btn.dataset.filter || 'all';
                page = 0;
                render();
            });

            prevBtn.addEventListener('click', function () {
                if (page > 0) {
                    page -= 1;
                    render();
                }
            });

            nextBtn.addEventListener('click', function () {
                const totalPages = Math.max(1, Math.ceil(filteredItems().length / config.perPage));
                if (page < totalPages - 1) {
                    page += 1;
                    render();
                }
            });

            progress.addEventListener('click', function (e) {
                const rect = progress.getBoundingClientRect();
                const ratio = Math.min(0.999, Math.max(0, (e.clientX - rect.left) / rect.width));
                const totalPages = Math.max(1, Math.ceil(filteredItems().length / config.perPage));
                page = Math.floor(ratio * totalPages);
                render();
            });

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    searchQuery = searchInput.value;
                    page = 0;
                    render();
                });
            }

            render();

            return {
                selectCategory: function (cat) {
                    const target = tabs.querySelector('[data-filter="' + CSS.escape(cat) + '"]');
                    if (target) {
                        target.click();
                    }
                }
            };
        }

        const nouveautesShelf = createShelfController({
            items: payload.nouveautes || [],
            perPage: 4,
            gridId: 'nouveautesGrid',
            tabsId: 'nouveautesTabs',
            prevId: 'nouveautesPrev',
            nextId: 'nouveautesNext',
            thumbId: 'nouveautesThumb',
            progressId: 'nouveautesProgress'
        });

        const catalogueShelf = createShelfController({
            items: payload.catalogue || [],
            perPage: 8,
            gridId: 'catalogueGrid',
            tabsId: 'catalogueTabs',
            prevId: 'cataloguePrev',
            nextId: 'catalogueNext',
            thumbId: 'catalogueThumb',
            progressId: 'catalogueProgress',
            searchId: 'catalogueSearch'
        });

        document.addEventListener('click', function (e) {
            const favBtn = e.target.closest('.btn-fav');
            if (favBtn) {
                const id = Number(favBtn.dataset.bookId);
                if (favorites.has(id)) {
                    favorites.delete(id);
                } else {
                    favorites.add(id);
                }
                localStorage.setItem('biblio_favs', JSON.stringify(Array.from(favorites)));
                document.querySelectorAll('.btn-fav[data-book-id="' + id + '"]').forEach(function (el) {
                    el.classList.toggle('is-liked', favorites.has(id));
                });
                return;
            }

            const jumpBanner = e.target.closest('[data-jump-category]');
            if (jumpBanner) {
                catalogueShelf.selectCategory(jumpBanner.dataset.jumpCategory);
            }
        });

        const moreBtn = document.getElementById('navMoreBtn');
        const dropdown = document.getElementById('navDropdown');
        if (moreBtn && dropdown) {
            moreBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                const open = dropdown.classList.toggle('is-open');
                moreBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
            document.addEventListener('click', function () {
                dropdown.classList.remove('is-open');
                moreBtn.setAttribute('aria-expanded', 'false');
            });
        }
    })();
    </script>
</body>
</html>

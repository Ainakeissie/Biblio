<?php
$pageCourante = '404';
$titre = $titre ?? 'Page introuvable — Biblio';
$cheminDemande = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$estConnecte = idConnecte() !== null;
include __DIR__ . '/../partials/public_header.php';
?>

    <main class="error-404-section">
        <div class="container">
            <div class="error-404-grid">
                <div>
                    <!-- <div class="error-404-badge">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                        <span>Erreur 404 • Rayon introuvable</span>
                    </div> -->

                    <div class="error-404-code" aria-hidden="true">404</div>
                    <h1 class="error-404-title">Ce chapitre ne figure pas dans nos rayons</h1>
                    <p class="error-404-copy">
                        La page que vous recherchez a peut-être été déplacée, archivée ou son adresse contient une erreur de saisie.
                        Vous pouvez effectuer une recherche directe dans notre fonds ou revenir vers l'accueil.
                    </p>

                    <!-- <div class="error-404-path" aria-label="Adresse demandée">
                        <span>Chemin :</span>
                        <code><?= e($cheminDemande) ?></code>
                    </div> -->

                    <!-- <form method="get" action="/livres" class="error-404-search" role="search">
                        <div class="error-404-search-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"/>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                            <input
                                type="search"
                                name="recherche"
                                class="error-404-search-input"
                                placeholder="Rechercher un titre ou un auteur…"
                                aria-label="Rechercher un titre ou un auteur"
                            >
                        </div>
                        <button type="submit" class="error-404-search-btn">Rechercher</button>
                    </form> -->

                    <div class="error-404-actions">
                        <a href="/" class="hero-cta">Retour à l'accueil</a>
                        <a href="/livres" class="error-404-btn-secondary">Parcourir le catalogue</a>
                    </div>
                </div>

                <aside class="error-404-visual" aria-label="Rayonnage de la bibliothèque">
                    <div class="error-404-shelf">
                        <div class="book-3d cover-theme-0 is-tilted-left" aria-hidden="true">
                            <div class="book-3d-front">
                                <span class="book-cover-cat">Classique</span>
                                <span class="book-cover-title">Les Misérables</span>
                                <span class="book-cover-author">Victor Hugo</span>
                            </div>
                            <div class="book-3d-pages"></div>
                        </div>

                        <div class="error-404-missing-slot" role="img" aria-label="Emplacement d'ouvrage vide portant le numéro 404">
                            <span class="error-404-bookmark" aria-hidden="true"></span>
                            <span class="error-404-slot-num">404</span>
                            <span class="error-404-slot-label">Page absente</span>
                        </div>

                        <div class="book-3d cover-theme-6 is-tilted-right" aria-hidden="true">
                            <div class="book-3d-front">
                                <span class="book-cover-cat">Catalogue</span>
                                <span class="book-cover-title">Index Biblio</span>
                                <span class="book-cover-author">Collection</span>
                            </div>
                            <div class="book-3d-pages"></div>
                        </div>
                    </div>

                    <div class="error-404-suggestions">
                        <a href="/#nouveautes" class="error-404-quick-link">
                            <span class="error-404-quick-title">Nouveautés</span>
                            <span class="error-404-quick-desc">Derniers ajouts</span>
                        </a>
                        <a href="/#catalogue" class="error-404-quick-link">
                            <span class="error-404-quick-title">Catalogue</span>
                            <span class="error-404-quick-desc">Explorer par genre</span>
                        </a>
                        <a href="<?= $estConnecte ? '/profil' : '/connexion' ?>" class="error-404-quick-link">
                            <span class="error-404-quick-title"><?= $estConnecte ? 'Mon profil' : 'Connexion' ?></span>
                            <span class="error-404-quick-desc"><?= $estConnecte ? 'Espace lecteur' : 'Accès membre' ?></span>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </main>

<?php include __DIR__ . '/../partials/public_footer.php'; ?>

<?php
$nbLivresBadge = isset($nbLivres) ? (int) $nbLivres : Livre::compter(Flight::db(), []);
$estConnecte = idConnecte() !== null;
?>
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
                <a href="/#catalogue" class="nav-link">Catalogue</a>
                <a href="/#nouveautes" class="nav-link">Nouveautés</a>
                <a href="/#chiffres" class="nav-link">En chiffres</a>
                <a href="<?= $estConnecte ? '/profil' : '/connexion' ?>" class="nav-link"><?= $estConnecte ? 'Mon profil' : 'Connexion' ?></a>
                <a href="<?= $estConnecte ? '/livres' : '/inscription' ?>" class="nav-link"><?= $estConnecte ? 'Tous les livres' : 'Inscription' ?></a>
            </nav>

            <div class="header-actions">
                <a href="<?= $estConnecte ? '/profil' : '/connexion' ?>" class="icon-square-btn" aria-label="Espace membre">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </a>
                <a href="/#catalogue" class="icon-square-btn" aria-label="Catalogue">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                    <span class="icon-badge"><?= $nbLivresBadge ?></span>
                </a>
            </div>
        </div>
    </footer>
    <div class="footer-bottom-bar">
        © <?= date('Y') ?> Biblio — Application de gestion de bibliothèque
    </div>

    <script>
    (function () {
        var moreBtn = document.getElementById('navMoreBtn');
        var dropdown = document.getElementById('navDropdown');
        if (moreBtn && dropdown) {
            moreBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                var open = dropdown.classList.toggle('is-open');
                moreBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
            document.addEventListener('click', function () {
                dropdown.classList.remove('is-open');
                moreBtn.setAttribute('aria-expanded', 'false');
            });
        }

        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = document.getElementById(btn.getAttribute('data-toggle-password'));
                if (!target) return;
                var isPwd = target.type === 'password';
                target.type = isPwd ? 'text' : 'password';
                btn.setAttribute('aria-pressed', isPwd ? 'true' : 'false');
            });
        });
    })();
    document.addEventListener('submit', function (evenement) {
        if (evenement.defaultPrevented) { return; }
        var boutons = evenement.target.querySelectorAll('button[type=submit], input[type=submit]');
        boutons.forEach(function (bouton) {
            bouton.disabled = true;
            if (bouton.tagName === 'BUTTON') { bouton.textContent = 'Enregistrement en cours…'; }
        });
    });
    </script>
</body>
</html>

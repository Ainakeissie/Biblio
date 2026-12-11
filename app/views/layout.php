<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titre ?? 'Bibliotheque') ?></title>
</head>
<body>
    <header>
        <h1>Bibliotheque</h1>
        <nav>
            <a href="/">Accueil</a>
            <a href="/livres">Livres</a>
            <?php if (!isset($_SESSION['user_id'])) { ?>
                <a href="/connexion">Connexion</a>
                <a href="/inscription">Inscription</a>
            <?php } else { ?>
                <a href="/profil">Profil</a>
                <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'gestionnaire' || $_SESSION['role'] === 'admin')) { ?>
                    <a href="/livres/ajouter">Ajouter un livre</a>
                    <a href="/livres/corbeille">Corbeille</a>
                <?php } ?>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') { ?>
                    <a href="/admin/utilisateurs">Administration</a>
                <?php } ?>
                <form method="post" action="/deconnexion" style="display:inline;" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfJeton()) ?>">
                    <button type="submit">Deconnexion</button>
                </form>
            <?php } ?>
        </nav>
    </header>

    <?php $messageFlash = lireFlash(); ?>
    <?php if ($messageFlash) { ?>
        <p><?= htmlspecialchars($messageFlash['message']) ?></p>
    <?php } ?>

    <main>
        <?php include $vueFichier; ?>
    </main>
    <script>
    document.addEventListener('submit', function (evenement) {
        if (evenement.defaultPrevented) { return; }   // envoi annulé (confirm refusé)
        var boutons = evenement.target.querySelectorAll('button[type=submit], input[type=submit]');
        boutons.forEach(function (bouton) {
            bouton.disabled = true;
            if (bouton.tagName === 'BUTTON') { bouton.textContent = 'Enregistrement en cours…'; }
        });
    });
    </script>
</body>
</html>

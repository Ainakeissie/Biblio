<nav>
    <?php if(estAdmin()) { ?>
        <a href="/">Accueil</a>
        <a href="/livres">Livres</a>
        <a href="/profil">Profil</a>
        <a href="/deconnexion">Deconnexion</a>
        <a href="/livres/ajouter">Ajouter livre</a>
        <a href="/corbeille">Corbeille</a>
    <?php } elseif(idConnecte() === null) { ?>
        <a href="/">Accueil</a>
        <a href="/inscription">Inscription</a>
        <a href="/connexion">Connexion</a>
    <?php } else { ?>
        <a href="/">Accueil</a>
        <a href="/livres">LIvres</a>
        <a href="/profil">Profil</a>
        <a href="/deconnexion">Deconnexion</a>
    <?php } ?>
</nav>
<nav>
    <a href="/">Accueil</a>
    <a href="/livres">Livres</a>

    <?php if (idConnecte() === null) { ?>
        <a href="/inscription">Inscription</a>
        <a href="/connexion">Connexion</a>
    <?php } else { ?>
        <a href="/mes-emprunts">Mes emprunts</a>
        <a href="/mes-achats">Mes achats</a>

        <?php if (estGestionnaire()) { ?>
            <a href="/emprunts">Emprunts</a>
            <a href="/emprunts/nouveau">Nouvel emprunt</a>
            <a href="/ventes">Ventes</a>
            <a href="/ventes/nouvelle">Nouvelle vente</a>
            <a href="/membres">Membres</a>
            <a href="/categories">Catégories</a>
            <a href="/tableau-de-bord">Tableau de bord</a>
            <a href="/livres/ajouter">Ajouter livre</a>
            <a href="/corbeille">Corbeille</a>
        <?php } ?>

        <?php if (estAdmin()) { ?>
            <a href="/admin/utilisateurs">Comptes</a>
            <a href="/admin/journal">Journal</a>
        <?php } ?>

        <a href="/profil">Profil</a>
        <a href="/deconnexion">Déconnexion</a>
    <?php } ?>
</nav>
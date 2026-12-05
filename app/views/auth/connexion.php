<h2>Connexion</h2>

<?php if (!empty($erreur)) { ?>
    <p><?= e($erreur) ?></p>
<?php } ?>

<form method="post" action="/connexion">
    <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">

    <div>
        <label>Email</label><br>
        <input type="email" name="email">
    </div>

    <div>
        <label>Mot de passe</label><br>
        <input type="password" name="mot_de_passe">
    </div>

    <button type="submit">Se connecter</button>
</form>

<p><a href="/mot-de-passe-oublie">Mot de passe oublie ?</a></p>

<h2>Inscription</h2>

<form method="post" action="/inscription">
    <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">

    <div>
        <label>Nom</label><br>
        <input type="text" name="nom" value="<?= e($donnees['nom'] ?? '') ?>">
        <?php if (!empty($erreurs['nom'])) { ?>
            <p><?= e($erreurs['nom']) ?></p>
        <?php } ?>
    </div>

    <div>
        <label>Email</label><br>
        <input type="email" name="email" value="<?= e($donnees['email'] ?? '') ?>">
        <?php if (!empty($erreurs['email'])) { ?>
            <p><?= e($erreurs['email']) ?></p>
        <?php } ?>
    </div>

    <div>
        <label>Mot de passe</label><br>
        <input type="password" name="mot_de_passe">
        <?php if (!empty($erreurs['mot_de_passe'])) { ?>
            <p><?= e($erreurs['mot_de_passe']) ?></p>
        <?php } ?>
    </div>

    <div>
        <label>Confirmation</label><br>
        <input type="password" name="confirmation">
        <?php if (!empty($erreurs['confirmation'])) { ?>
            <p><?= e($erreurs['confirmation']) ?></p>
        <?php } ?>
    </div>

    <button type="submit">S'inscrire</button>
</form>

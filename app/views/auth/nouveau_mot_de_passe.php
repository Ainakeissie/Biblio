<h2>Nouveau mot de passe</h2>

<form method="post" action="/reinitialisation/<?= e($jeton) ?>" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
    <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">

    <div>
        <label>Nouveau mot de passe</label><br>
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

    <button type="submit">Changer le mot de passe</button>
</form>

<h2>Mot de passe oublie</h2>

<?php if (!empty($message)) { ?>
    <p><?= e($message) ?></p>
<?php } ?>

<form method="post" action="/mot-de-passe-oublie" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
    <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">
    <div>
        <label>Email</label><br>
        <input type="email" name="email">
    </div>
    <button type="submit">Envoyer le lien</button>
</form>

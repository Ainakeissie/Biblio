<h2>Mon profil</h2>

<h3>Mes informations</h3>
<form method="post" action="/profil" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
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

    <button type="submit">Enregistrer</button>
</form>

<h3>Changer mon mot de passe</h3>
<form method="post" action="/profil/mot-de-passe" onsubmit="var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
    <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">

    <div>
        <label>Ancien mot de passe</label><br>
        <input type="password" name="ancien">
        <?php if (!empty($erreursMdp['ancien'])) { ?>
            <p><?= e($erreursMdp['ancien']) ?></p>
        <?php } ?>
    </div>

    <div>
        <label>Nouveau mot de passe</label><br>
        <input type="password" name="nouveau">
        <?php if (!empty($erreursMdp['nouveau'])) { ?>
            <p><?= e($erreursMdp['nouveau']) ?></p>
        <?php } ?>
    </div>

    <div>
        <label>Confirmation</label><br>
        <input type="password" name="confirmation">
        <?php if (!empty($erreursMdp['confirmation'])) { ?>
            <p><?= e($erreursMdp['confirmation']) ?></p>
        <?php } ?>
    </div>

    <button type="submit">Changer le mot de passe</button>
</form>

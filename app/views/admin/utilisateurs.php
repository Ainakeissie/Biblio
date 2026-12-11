<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des comptes</title>
</head>
<body>
    <?php
    $utilisateurs = $utilisateurs ?? [];
    $recherche = $recherche ?? '';
    $monId = (int) (idConnecte() ?? 0);
    $roles = ['membre', 'gestionnaire', 'admin'];
    ?>

    <h1>Gestion des comptes</h1>

    <?php if (!empty($_SESSION['flash'])) { ?>
        <p><?= e($_SESSION['flash']['message'] ?? '') ?></p>
        <?php unset($_SESSION['flash']); ?>
    <?php } ?>

    <form method="get" action="/admin/utilisateurs">
        <label for="recherche">Recherche (nom ou e-mail)</label>
        <input type="text" id="recherche" name="recherche" value="<?= e($recherche) ?>">
        <button type="submit">Rechercher</button>
    </form>

    <?php if (empty($utilisateurs)) { ?>
        <p>Aucun compte trouvé.</p>
    <?php } else { ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>E-mail</th>
                    <th>E-mail vérifié</th>
                    <th>Rôle</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($utilisateurs as $u) { ?>
                    <?php $idUtilisateur = (int) ($u['id'] ?? 0); ?>
                    <tr>
                        <td><?= e((string) ($u['nom'] ?? '')) ?></td>
                        <td><?= e((string) ($u['email'] ?? '')) ?></td>
                        <td><?= !empty($u['email_verifie_le']) ? 'Oui' : 'Non' ?></td>
                        <td><?= e((string) ($u['role'] ?? '')) ?></td>
                        <td>
                            <?php if ($idUtilisateur === $monId) { ?>
                                Vous
                            <?php } else { ?>
                                <form method="post" action="/admin/utilisateurs/<?= $idUtilisateur ?>/role" onsubmit="if(!confirm('Changer le rôle de cette personne ?')) return false; var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                                    <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">
                                    <select name="role">
                                        <?php foreach ($roles as $role) { ?>
                                            <option value="<?= e($role) ?>" <?= (($u['role'] ?? '') === $role) ? 'selected' : '' ?>>
                                                <?= e($role) ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <button type="submit">Modifier</button>
                                </form>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</body>
</html>

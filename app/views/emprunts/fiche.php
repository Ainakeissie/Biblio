<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche emprunt</title>
</head>
<body>
    <?php
    $emprunt = $emprunt ?? null;
    $lignes = $lignes ?? [];
    $role = $_SESSION['role'] ?? '';
    $estGestionnaire = ($role === 'gestionnaire' || $role === 'admin');
    $lienRetourListe = $estGestionnaire ? '/emprunts' : '/mes-emprunts';
    ?>

    <?php if (!empty($_SESSION['flash'])) { ?>
        <p><?= e($_SESSION['flash']['message'] ?? '') ?></p>
        <?php unset($_SESSION['flash']); ?>
    <?php } ?>

    <?php if ($emprunt === null) { ?>
        <p>Emprunt introuvable.</p>
    <?php } else { ?>
        <?php
        $nbLignes = count($lignes);
        $nbNonRendus = 0;
        foreach ($lignes as $l) {
            if (empty($l['date_retour'])) {
                $nbNonRendus++;
            }
        }
        ?>
        <h1>Emprunt n° <?= e((string) $emprunt->id) ?></h1>
        <p><?= e((string) $nbLignes) ?> livre(s), dont <?= e((string) $nbNonRendus) ?> non rendu(s)</p>

        <p>
            Membre :
            <?php if ($estGestionnaire) { ?>
                <a href="/membres/<?= e((string) $emprunt->utilisateur_id) ?>"><?= e($emprunt->nom_membre ?? '') ?></a>
            <?php } else { ?>
                <?= e($emprunt->nom_membre ?? '') ?>
            <?php } ?>
        </p>
        <p>Date d'emprunt : <?= e(formatDate($emprunt->date_emprunt ?? null)) ?></p>
        <p>Date de retour prévue : <?= e(formatDate($emprunt->date_retour_prevue ?? null)) ?></p>
        <p>Statut : <?= e(libelleStatut($emprunt->statut ?? '')) ?></p>

        <h2>Livres</h2>
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Retour</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($lignes)) { ?>
                    <tr>
                        <td colspan="3">Aucune ligne.</td>
                    </tr>
                <?php } else { ?>
                    <?php foreach ($lignes as $ligne) { ?>
                        <tr>
                            <td>
                                <a href="/livres/<?= e((string) ($ligne['livre_id'] ?? '')) ?>">
                                    <?= e((string) ($ligne['titre'] ?? '')) ?>
                                </a>
                            </td>
                            <td><?= e((string) ($ligne['auteur'] ?? '')) ?></td>
                            <td>
                                <?php if (!empty($ligne['date_retour'])) { ?>
                                    Rendu le <?= e(formatDate($ligne['date_retour'])) ?>
                                <?php } else { ?>
                                    Non rendu
                                    <?php if ($estGestionnaire) { ?>
                                        <form method="post" action="/emprunts/<?= e((string) $emprunt->id) ?>/lignes/<?= e((string) ($ligne['id'] ?? '')) ?>/retour" style="display:inline;" onsubmit="if(!confirm('Marquer ce livre comme rendu ?')) return false; var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
                                            <input type="hidden" name="csrf" value="<?= e(csrfJeton()) ?>">
                                            <button type="submit">Marquer comme rendu</button>
                                        </form>
                                    <?php } ?>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } ?>
            </tbody>
        </table>

        <p><a href="<?= e($lienRetourListe) ?>">Retour à la liste</a></p>
    <?php } ?>
</body>
</html>

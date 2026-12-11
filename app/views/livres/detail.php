<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($livre->titre) ?></title>
</head>
<body>
    <?php if (!empty($_SESSION['flash'])) { ?>
        <p><?= htmlspecialchars($_SESSION['flash']['message']) ?></p>
        <?php unset($_SESSION['flash']); ?>
    <?php } ?>
    <h1><?= htmlspecialchars($livre->titre) ?></h1>

    <p><strong>Auteur :</strong> <?= htmlspecialchars($livre->auteur) ?></p>
    <p><strong>Categorie :</strong> <?= htmlspecialchars($livre->categorie_nom ?? '') ?></p>
    <p><strong>ISBN :</strong> <?= htmlspecialchars($livre->isbn ?? '') ?></p>
    <p><strong>Annee :</strong> <?= htmlspecialchars((string) ($livre->annee ?? '')) ?></p>
    <p><strong>Description :</strong> <?= htmlspecialchars($livre->description ?? '') ?></p>
    <p><strong>Disponibilité :</strong> <?= !empty($livre->emprunte) ? 'Emprunté' : 'Disponible' ?></p>

    <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'gestionnaire' || $_SESSION['role'] === 'admin')) { ?>
        <h2>Historique des emprunts</h2>
        <?php if (empty($historique)) { ?>
            <p>Aucun emprunt pour ce livre.</p>
        <?php } else { ?>
            <?php $statuts = ['en_cours' => 'En cours', 'en_retard' => 'En retard', 'termine' => 'Terminé']; ?>
            <table border="1">
                <thead>
                    <tr>
                        <th>Emprunt</th>
                        <th>Membre</th>
                        <th>Date d'emprunt</th>
                        <th>Retour prévue</th>
                        <th>Retour</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historique as $h) { ?>
                        <tr>
                            <td><a href="/emprunts/<?= htmlspecialchars((string) $h['emprunt_id']) ?>">Emprunt n° <?= htmlspecialchars((string) $h['emprunt_id']) ?></a></td>
                            <td><?= htmlspecialchars($h['nom_membre']) ?></td>
                            <td><?= htmlspecialchars($h['date_emprunt']) ?></td>
                            <td><?= htmlspecialchars($h['date_retour_prevue']) ?></td>
                            <td><?= $h['date_retour'] ? htmlspecialchars($h['date_retour']) : 'Non rendu' ?></td>
                            <td><?= htmlspecialchars($statuts[$h['statut']] ?? $h['statut']) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    <?php } ?>

    <p><a href="<?= htmlspecialchars($retour ?? '/livres') ?>">Retour a la liste</a></p>

    <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'gestionnaire' || $_SESSION['role'] === 'admin')) { ?>
        <?php if (empty($livre->emprunte)) { ?>
            <p><a href="/emprunts/nouveau?livre=<?= htmlspecialchars((string) $livre->id) ?>">Emprunter ce livre</a></p>
        <?php } ?>
        <p><a href="/livres/<?= htmlspecialchars((string) $livre->id) ?>/modifier">Modifier</a></p>
        <form method="post" action="/livres/<?= htmlspecialchars((string) $livre->id) ?>/archiver" onsubmit="if(!confirm('Archiver ce livre ?')) return false; var b=this.querySelector('button[type=\'submit\']'); if(b){b.disabled=true;b.textContent='Enregistrement en cours…';}">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'] ?? '') ?>">
            <button type="submit">Archiver</button>
        </form>
    <?php } ?>
</body>
</html>

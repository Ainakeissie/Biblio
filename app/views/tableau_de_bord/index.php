<?php
$indicateurs = $indicateurs ?? [];
$pageCourante = 'tableau-de-bord';
$titre = 'Tableau de bord — Biblio';
include __DIR__ . '/../partials/public_header.php';

$cartes = [
    [
        'label' => 'Livres (catalogue)',
        'valeur' => (int) ($indicateurs['livres_total'] ?? 0),
        'description' => 'Livres non archivés dans le catalogue.',
    ],
    [
        'label' => 'Livres disponibles',
        'valeur' => (int) ($indicateurs['livres_disponibles'] ?? 0),
        'description' => 'Livres actuellement empruntables.',
    ],
    [
        'label' => 'Livres empruntés',
        'valeur' => (int) ($indicateurs['livres_empruntes'] ?? 0),
        'description' => 'Livres en cours d\'emprunt.',
    ],
    [
        'label' => 'Emprunts en cours',
        'valeur' => (int) ($indicateurs['emprunts_en_cours'] ?? 0),
        'description' => 'Emprunts non terminés et non en retard.',
    ],
    [
        'label' => 'Emprunts en retard',
        'valeur' => (int) ($indicateurs['emprunts_en_retard'] ?? 0),
        'description' => 'Emprunts dont la date de retour est dépassée.',
    ],
    [
        'label' => 'Membres',
        'valeur' => (int) ($indicateurs['membres'] ?? 0),
        'description' => 'Comptes membres inscrits.',
    ],
];
?>

    <main class="page-section">
        <div class="container">
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Gestion</div>
                    <h1 class="page-title">Tableau de bord</h1>
                    <p class="page-subtitle">
                        Vue d'ensemble de l'activité de la bibliothèque.
                    </p>
                </div>
            </div>

            <div class="book-attributes" style="margin-top: 8px;">
                <?php foreach ($cartes as $carte) { ?>
                    <div class="book-attr">
                        <div class="book-attr-label"><?= e($carte['label']) ?></div>
                        <div class="book-attr-value" style="font-size: 1.6rem; font-weight: 700; line-height: 1.2;">
                            <?= e((string) $carte['valeur']) ?>
                        </div>
                        <p class="page-subtitle" style="margin: 8px 0 0; font-size: 0.9rem;">
                            <?= e($carte['description']) ?>
                        </p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </main>

<?php include __DIR__ . '/../partials/public_footer.php'; ?>

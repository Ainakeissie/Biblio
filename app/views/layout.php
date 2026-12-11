<?php
$titre = $titre ?? 'Biblio — Bibliothèque en ligne';
$pageCourante = $pageCourante ?? '';
include __DIR__ . '/partials/public_header.php';
include $vueFichier;
include __DIR__ . '/partials/public_footer.php';

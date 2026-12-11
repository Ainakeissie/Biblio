<?php

function e($texte)
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function flash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function lireFlash()
{
    if (isset($_SESSION['flash'])) {
        $message = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $message;
    }
    return null;
}

function csrfJeton()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrfVerifier($jeton)
{
    if (empty($jeton) || empty($_SESSION['csrf']) || $jeton !== $_SESSION['csrf']) {
        Flight::halt(403, 'Acces refuse');
    }
}

function idConnecte()
{
    return $_SESSION['user_id'] ?? null;
}

function estGestionnaire()
{
    return isset($_SESSION['role']) && ($_SESSION['role'] === 'gestionnaire' || $_SESSION['role'] === 'admin');
}

function estAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function afficher($vue, $donnees = [])
{
    extract($donnees);
    $vueFichier = __DIR__ . '/../views/' . $vue . '.php';
    include __DIR__ . '/../views/layout.php';
}

function ecrireLien($email, $lien)
{
    $ligne = date('Y-m-d H:i:s') . ' | ' . $email . ' | ' . $lien . "\n";
    file_put_contents(__DIR__ . '/../../emails.log', $ligne, FILE_APPEND);
}

const DUREE_EMPRUNT_JOURS = 14; // à justifier par une source

function formatDate($date)
{
    if (empty($date)) {
        return '-';
    }
    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return '-';
    }
    return date('d/m/Y', $timestamp);
}

function libelleStatut($statut)
{
    if ($statut === 'en_cours') {
        return 'En cours';
    }
    if ($statut === 'en_retard') {
        return 'En retard';
    }
    if ($statut === 'termine') {
        return 'Terminé';
    }
    return (string) $statut;
}

function formatPrix($prix)
{
    if ($prix === null || $prix === '') {
        return '-';
    }
    return number_format((int) $prix, 0, ',', ' ') . ' Ar';
}

function libelleStatutVente($statut)
{
    $libelles = [
        'en_attente' => 'En attente',
        'confirmee' => 'Confirmée',
        'annulee' => 'Annulée',
    ];
    return $libelles[$statut] ?? (string) $statut;
}

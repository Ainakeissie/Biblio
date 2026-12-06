<?php 
function afficher($vue, $donnees = []){
    extract($donnees);
    ob_start();
    require __DIR__ . '/../views/' . $vue . '.php';
    $contenu = ob_get_clean();
    require __DIR__.'/../views/layout.php';
}

function estAdmin(){
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function idConnecte(){
    return $_SESSION['id'] ?? null;
}

function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function flash($type, $message){
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function lireFlash() {
    if(isset($_SESSION['flash'])){
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function csrfJeton() {
    if(empty($_SESSION['csrf_jeton'])) {
        $_SESSION['csrf_jeton'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_jeton'];
}

function csrfVerifier(?string $jeton): bool {
    return isset($_SESSION['csrf_jeton']) && hash_equals($_SESSION['csrf_jeton'], $jeton);
}
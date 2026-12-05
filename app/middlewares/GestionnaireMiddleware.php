<?php

class GestionnaireMiddleware
{
    public function before($params)
    {
        if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'gestionnaire' && $_SESSION['role'] !== 'admin')) {
            Flight::halt(403, 'Acces refuse');
        }
    }
}

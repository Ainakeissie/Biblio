<?php

class AuthMiddleware
{
    public function before($params)
    {
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/connexion');
            exit;
        }
    }
}

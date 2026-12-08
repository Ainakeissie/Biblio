<?php

class AdminMiddleware
{
    public function before($params)
    {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            Flight::halt(403, 'Acces refuse');
        }
    }
}

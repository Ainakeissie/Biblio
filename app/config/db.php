<?php
Flight::register(
    'db',
    PDO::class,
    ['sqlite:' . __DIR__ . '/../../database/bibliotheque.db'],
    function (PDO $db): void {
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->exec('PRAGMA foreign_keys = ON');
    }
);
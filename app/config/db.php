<?php

Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/../../database/database.db'], function ($db) {
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('PRAGMA foreign_keys = ON');
});

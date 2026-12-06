<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

session_start();                             

require __DIR__.'/../vendor/autoload.php'; 
require __DIR__.'/../app/config/helpers.php';
require __DIR__.'/../app/config/routes.php';
Flight::set('flight.views.path', __DIR__.'/../app/views');

Flight::start();                           
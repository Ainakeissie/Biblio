<?php

require __DIR__ . '/../vendor/autoload.php';

session_start();

Flight::path(__DIR__ . '/../app/controllers');
Flight::path(__DIR__ . '/../app/api');
Flight::path(__DIR__ . '/../app/api/v1');
Flight::path(__DIR__ . '/../app/models');
Flight::path(__DIR__ . '/../app/middlewares');
Flight::path(__DIR__ . '/../app/services');

Flight::set('flight.views.path', __DIR__ . '/../app/views');

require __DIR__ . '/../app/config/db.php';
require __DIR__ . '/../app/config/helpers.php';
require __DIR__ . '/../app/config/routes.php';
require __DIR__ . '/../app/api/routes.php';

Flight::start();

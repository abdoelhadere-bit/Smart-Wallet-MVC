<?php
declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();

$config = require __DIR__ . '/../config/config.php';

require __DIR__ . '/../app/core/App.php';
require __DIR__ . '/../app/core/Controller.php';
require __DIR__ . '/../app/core/Database.php';

$app = new App($config);
$app->run($config);

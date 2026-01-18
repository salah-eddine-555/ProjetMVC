<?php
// require '../views/auth/inscription.php';

require __DIR__ . '../../app/views/index.php';

use App\Core\Router;

$route = new Router();
$route->dispatcher();
<?php
require_once __DIR__ . '/vendor/autoload.php';

use Alimama\Models\DB;
use Alimama\Models\Session;
use Alimama\Controllers\AppRouter;

Session::start();

$router = new AppRouter();
$router->route($_SERVER['REQUEST_URI']);
?>
<?php
require_once __DIR__ . '/models/DB.php';
require_once __DIR__ . '/models/Session.php';
require_once __DIR__ . '/controllers/AppRouter.php';

Session::start();

$router = new AppRouter();
$router->route($_SERVER['REQUEST_URI']);
?>
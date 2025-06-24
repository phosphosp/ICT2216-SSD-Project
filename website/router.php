<?php
require_once __DIR__ . '/vendor/autoload.php';

use Alimama\Models\DB;
use Alimama\Models\Session;
use Alimama\Controllers\AppRouter;

Session::start();

// strip query string from request URI to match clean route paths (i.e. /product-details?id=1 -> /product-details)
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// query strings like ?id=1 or ?order=xyz are still available via $_GET['id'], $_GET['order'], etc.
$router = new AppRouter();
$router->route($path);
?>
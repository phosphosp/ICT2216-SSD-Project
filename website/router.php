<?php
// load config
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';

// grab url path (i.e. visiting http://localhost:8080/products sets $request = '/products')
$request = $_SERVER['REQUEST_URI'];

switch ($request) {
    case '/' :
    case '/index':
        require __DIR__ . '/views/index.php';
        break;

    case '/products':
        require __DIR__ . '/views/products.php';
        break;

    case '/login':
        require __DIR__ . '/forms/loginform.php';
        break;

    case '/register':
        require __DIR__ . '/forms/registerform.php';
        break;

    // if no case matches, respond with 404 HTTP code and message
    default:
        http_response_code(404);
        echo "404 Not Found";
        break;
}

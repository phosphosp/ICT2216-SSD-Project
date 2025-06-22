<?php
namespace Alimama\Controllers;

class AppRouter {
    // routes the incoming HTTP request to appropriate handler
    // (i.e. visiting http://localhost:8080/products sets $request = '/products')
    public function route($request) {
        switch ($request) {
            case '/' :
            case '/index':
                require __DIR__ . '/../views/index.php';
                break;

            case '/products':
                require __DIR__ . '/../views/products.php';
                break;

            case '/login':
                require __DIR__ . '/../views/login.php';
                break;

            case '/register':
                require __DIR__ . '/../views/register.php';
                break;

            // if no case matches, respond with 404 HTTP code and message
            default:
                http_response_code(404);
                echo "404 Not Found";
                break;
        }
    }
}
?>
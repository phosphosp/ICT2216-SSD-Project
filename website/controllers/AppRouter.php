<?php
namespace Alimama\Controllers;

// Catch any unhandled errors and redirect them to a general error page. (comment out if affecting testing.)
error_reporting(E_ALL);//Remove if needed
ini_set('display_errors', 0); // Disable displaying errors on the screen

/** @psalm-suppress UnusedClosureParam */
set_error_handler(function($errno, $errstr, $errfile, $errline) { //Global error handeler
    header("Location: /error");
    exit();
});

/** @psalm-suppress UnusedClosureParam */
set_exception_handler(function($exception) { // Global exception handler 
    header("Location: /error");
    exit();
});

/** @psalm-suppress UnusedClass */
class AppRouter {
    // routes the incoming HTTP request to appropriate handler
    // (i.e. visiting http://localhost:8080/products sets $request = '/products')
    public function route($request) {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        switch ($request) {
            case '/' :
            case '/index':
                require __DIR__ . '/ProductController.php';
                // if ($method === 'GET'){
                    (new ProductController())->getMainPageProducts();
                // }
                break;

            case '/login':
                require_once __DIR__ . '/UserController.php';
                (new UserController())->loginUser();
                break;

            case '/register':
                require_once __DIR__ . '/UserController.php';
                (new UserController())->registerUser();
                break;

            case '/logout':
                require_once __DIR__ . '/UserController.php';
                (new UserController())->logout();
                break;

            case '/userpage':
                require_once __DIR__ . '/UserController.php';
                (new UserController())->updateUser();
                break;

            case '/deleteuser':
                require_once __DIR__ . '/UserController.php';
                (new UserController())->deleteUser();
                break;

            case '/changePassword':
                require_once __DIR__ . '/UserController.php';
                (new UserController())->changePassword();
            break;

            case '/shipping':
                require_once __DIR__ . '/ShippingController.php';
                if ($method === 'POST') {
                    (new ShippingController())->addShipping();
                } else if ($method === 'PUT') {
                    (new ShippingController())->updateShipping();
                } else if ($method === 'DELETE') {
                    (new ShippingController())->deleteShipping();
                }
                break;

            case '/products':
                require __DIR__ . '/ProductController.php';
                if ($method === 'GET'){
                    (new ProductController())->getMyProducts();
                } else if ($method === 'POST'){
                    (new ProductController())->addProduct();
                }
                break;

            case '/product-details':
                require __DIR__ . '/ProductController.php';
                if ($method === 'GET'){
                    (new ProductController())->getProductDetails();
                } else if ($method === 'POST'){
                    (new ProductController())->updateProduct();
                } else if ($method === 'DELETE'){
                    (new ProductController())->deleteProduct();
                }
                break;

            case '/payment':
                require __DIR__ . '/PaymentController.php';
                if ($method === 'POST'){
                    (new PaymentController())->addPayment();
                } else if ($method === 'PUT'){
                    (new PaymentController())->updatePayment();
                } else if ($method === 'DELETE'){
                    (new PaymentController())->deletePayment();
                }
                break;

            case '/cart':
                require __DIR__ . '/CartController.php';
                if ($method === 'GET'){
                    (new CartController())->getCart();
                } else if ($method === 'POST'){
                    (new CartController())->addProductToCart();
                }
                break;

            case '/cart/increment':
                require __DIR__ . '/CartController.php';
                (new CartController())->incrementProductQuantity();
                break;

            case '/cart/decrement':
                require __DIR__ . '/CartController.php';
                (new CartController())->decrementProductQuantity();
                break;

            case '/cart/delete':
                require __DIR__ . '/CartController.php';
                (new CartController())->deleteProductFromCart();
                break;

            case '/checkout/process':
                require_once __DIR__ . '/OrderController.php';
                if ($method === 'POST') {
                    (new OrderController())->createOrder();
                } else {
                    http_response_code(405);
                    echo "Method Not Allowed.";
                }
                break;

            case '/checkout':
                require __DIR__ . '/../views/checkout.php';
                break;

            case '/orders':
                require_once __DIR__ . '/OrderController.php';
                if ($method === 'GET') {
                    (new OrderController())->getMyOrders();
                }
                break;

            // CORRECTED: Route for order details to call the controller method
            case '/order-details':
                require_once __DIR__ . '/OrderController.php'; // Ensure OrderController is included
                if ($method === 'GET') {
                    (new OrderController())->getOrderDetails(); // Call the getOrderDetails method
                } else {
                    http_response_code(405); // Method Not Allowed for non-GET requests
                    echo "Method Not Allowed.";
                }
                break;

            case '/reviews/add':
                require_once __DIR__ . '/ReviewController.php';
                if ($method === 'POST') {
                    (new ReviewController())->addReview();
                }
                break;

            case '/reviews/edit':
                require_once __DIR__ . '/ReviewController.php';
                if ($method === 'POST') {
                    (new ReviewController())->editReview();
                }
                break;

            case '/reviews/delete':
                require_once __DIR__ . '/ReviewController.php';
                if ($method === 'POST') {
                    (new ReviewController())->deleteReview();
                }
                break;

            case '/search':
                require_once __DIR__ . '/ProductController.php';
                (new ProductController())->searchProducts();
                break;

            case '/error':
                require __DIR__ . '/../views/error.php';
                break;

            default:
                http_response_code(404);
                echo "404 Not Found";
                break;
        }
    }
}
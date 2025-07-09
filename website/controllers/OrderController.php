<?php
namespace Alimama\Controllers;

use Alimama\Boundary\BaseUI;
use Alimama\Boundary\OrderUI;
use Alimama\Models\DB;
use Alimama\Models\Session;
use Alimama\Models\OrderEntity;
use Alimama\Models\OrderItemEntity;
use Alimama\Models\CartItemEntity;
use Alimama\Models\ShippingEntity;
use Stripe\Stripe;
use Stripe\PaymentMethod;

class OrderController {
    /**
     * Displays all orders for the logged-in user.
     */
    public function getMyOrders() {
        Session::start();

        if (!Session::isLoggedIn()) {
            BaseUI::redirectTo('/login');
            return;
        }

        $user_id = Session::get('user_id');
        $conn = DB::getConnection();

        if (!$conn) {
            error_log("ERROR: getMyOrders - Database connection failed.");
            BaseUI::showError("Database error.");
            return;
        }

        // Prepare and execute statement to fetch orders for the user
        $stmt = $conn->prepare("SELECT o.*, u.user_name FROM order_table o JOIN user_table u ON o.user_id = u.user_id WHERE o.user_id = ? ORDER BY o.created_at DESC");

        if ($stmt === false) {
            error_log("ERROR: getMyOrders - prepare() failed: " . $conn->error);
            BaseUI::showError("Database error.");
            return;
        }

        $bind_success = $stmt->bind_param("i", $user_id);
        if ($bind_success === false) {
            error_log("ERROR: getMyOrders - bind_param() failed: " . $stmt->error);
            BaseUI::showError("Database error.");
            return;
        }

        $exec_success = $stmt->execute();
        if ($exec_success === false) {
            error_log("ERROR: getMyOrders - execute() failed: " . $stmt->error);
            BaseUI::showError("Database error.");
            return;
        }

        $result = $stmt->get_result();

        $orders = [];
        if (is_object($result)) {
            while ($row = $result->fetch_assoc()) {
                $orders[] = new OrderEntity($row);
            }
        } else {
            error_log("ERROR: getMyOrders - get_result() returned no valid result object.");
        }
        $stmt->close();
        $conn->close();

        OrderUI::viewMyOrders($orders);
    }

    /**
     * Creates a new order from cart items during checkout.
     */
    public function createOrder() {
        Session::start();
        if (!Session::isLoggedIn()) {
            BaseUI::redirectTo('/login');
            return;
        }

        // Validate CSRF Token
        $csrf_token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            return;
        }

        // Validate inputs
        $shipping_address_id = isset($_POST['shipping_address_id']) && is_numeric($_POST['shipping_address_id']) ? (int)$_POST['shipping_address_id'] : 0;
        $payment_card_id = isset($_POST['payment_card_id']) && is_numeric($_POST['payment_card_id']) ? (int)$_POST['payment_card_id'] : 0;

        if ($shipping_address_id <= 0 || $payment_card_id <= 0) {
            BaseUI::showError("Shipping address or payment method not selected.");
            return;
        }

        $user_id = Session::get('user_id');
        $conn = DB::getConnection();

        if (!$conn) {
            error_log("ERROR: createOrder - Database connection failed.");
            BaseUI::showError("Database error.");
            return;
        }

        // Validate ownership of shipping address and payment method
        $stmt = $conn->prepare("SELECT address_id FROM shipping_address_table WHERE address_id = ? AND user_id = ?");
        $stmt->bind_param("ii", $shipping_address_id, $user_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows !== 1) {
            $stmt->close();
            BaseUI::showError("Invalid shipping address.");
            return;
        }
        $stmt->close();
        $stmt = $conn->prepare("SELECT card_id FROM credit_card_table WHERE card_id = ? AND user_id = ?");
        $stmt->bind_param("ii", $payment_card_id, $user_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows !== 1) {
            $stmt->close();
            BaseUI::showError("Invalid payment method.");
            return;
        }
        $stmt->close();

        // Start transaction
        $conn->begin_transaction();

        try {
            // Fetch cart items for the user
            $stmt = $conn->prepare("SELECT ci.product_id, p.product_name, p.product_price, ci.product_quantity FROM cart_table ci JOIN product_table p ON ci.product_id = p.product_id WHERE ci.user_id = ?");
            if ($stmt === false) {
                throw new \Exception("Failed to prepare cart item query: " . $conn->error);
            }
            $stmt->bind_param("i", $user_id);
            if (!$stmt->execute()) {
                throw new \Exception("Failed to execute cart item query: " . $stmt->error);
            }
            $cartResult = $stmt->get_result();

            $cartItems = [];
            $orderTotal = 0.0;
            while ($row = $cartResult->fetch_assoc()) {
                $cartItem = new CartItemEntity([
                    'product_id' => $row['product_id'],
                    'product_name' => $row['product_name'],
                    'product_price' => $row['product_price'],
                    'product_quantity' => $row['product_quantity']
                ]);
                $cartItems[] = $cartItem;
                $orderTotal += (float) $cartItem->getProductPrice() * (float) $cartItem->getProductQuantity();
            }
            $stmt->close();

            if (empty($cartItems)) {
                BaseUI::redirectTo('/cart'); // Redirect if cart is empty
                return;
            }

            // Inventory validation
            foreach ($cartItems as $item) {
                $product_id = $item->getProductId();
                $cart_qty = $item->getProductQuantity();

                $stmt = $conn->prepare("SELECT product_inventory FROM product_table WHERE product_id = ?");
                if ($stmt === false) {
                    throw new \Exception("Failed to prepare inventory check query: " . $conn->error);
                }
                $stmt->bind_param("i", $product_id);
                if (!$stmt->execute()) {
                    throw new \Exception("Failed to execute inventory check query: " . $stmt->error);
                }
                $result = $stmt->get_result();
                $available_stock = 0;
                if ($row = $result->fetch_assoc()) {
                    $available_stock = $row['product_inventory'];
                }
                $stmt->close();

                if ($cart_qty > $available_stock) {
                    $conn->rollback(); // roll back transaction if already started
                    BaseUI::showError("Sorry, '{$item->getProductName()}' does not have enough stock to fulfill your order.");
                    return;
                }
            }

            error_log("DEBUG: Cart items during checkout for user_id " . $user_id . ": " . print_r($cartItems, true));

            // Create new order
            $order_date = date('Y-m-d H:i:s');
            $status = 'Pending'; // Default status

            $stmt = $conn->prepare("INSERT INTO order_table (user_id, order_total, created_at, order_status, address_id, card_id) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt === false) {
                throw new \Exception("Failed to prepare order insertion: " . $conn->error);
            }
            $stmt->bind_param("idssii", $user_id, $orderTotal, $order_date, $status, $shipping_address_id, $payment_card_id);
            if (!$stmt->execute()) {
                throw new \Exception("Failed to execute order insertion: " . $stmt->error);
            }
            $order_id = $conn->insert_id; // Get the newly created order ID
            $stmt->close();

            // Insert order items
            $stmt = $conn->prepare("INSERT INTO order_item_table (order_id, product_id, product_quantity, product_price, product_name) VALUES (?, ?, ?, ?, ?)");
            if ($stmt === false) {
                throw new \Exception("Failed to prepare order item insertion: " . $conn->error);
            }

            foreach ($cartItems as $item) {
                $product_id = $item->getProductId();
                $quantity = $item->getProductQuantity();
                $price_at_purchase = $item->getProductPrice(); // Use product price from cart at time of purchase
                $product_name = $item->getProductName();

                $stmt->bind_param("iiids", $order_id, $product_id, $quantity, $price_at_purchase, $product_name);
                if (!$stmt->execute()) {
                    throw new \Exception("Failed to insert order item: " . $stmt->error);
                }
            }
            $stmt->close();

            // Update Product Quantities
            foreach ($cartItems as $item) {
                $product_id = $item->getProductId();
                $ordered_quantity = $item->getProductQuantity();

                // Get current product quantity from product_table
                $stmt = $conn->prepare("SELECT product_inventory FROM product_table WHERE product_id = ?");
                if ($stmt === false) {
                    throw new \Exception("Failed to prepare product quantity query: " . $conn->error);
                }
                $stmt->bind_param("i", $product_id);
                if (!$stmt->execute()) {
                    throw new \Exception("Failed to execute product quantity query: " . $stmt->error);
                }
                $productResult = $stmt->get_result();
                $current_product_quantity = 0;
                if ($row = $productResult->fetch_assoc()) {
                    $current_product_quantity = $row['product_inventory'];
                }
                $stmt->close();

                // Calculate new quantity
                $new_quantity = $current_product_quantity - $ordered_quantity;

                // Update product_table with the new quantity
                $stmt = $conn->prepare("UPDATE product_table SET product_inventory = ? WHERE product_id = ?");
                if ($stmt === false) {
                    throw new \Exception("Failed to prepare product quantity update: " . $conn->error);
                }
                $stmt->bind_param("ii", $new_quantity, $product_id);
                if (!$stmt->execute()) {
                    throw new \Exception("Failed to update product quantity: " . $stmt->error);
                }
                $stmt->close();
            }

            // Clear the user's cart
            $stmt = $conn->prepare("DELETE FROM cart_table WHERE user_id = ?");
            if ($stmt === false) {
                throw new \Exception("Failed to prepare cart clear: " . $conn->error);
            }
            $stmt->bind_param("i", $user_id);
            if (!$stmt->execute()) {
                throw new \Exception("Failed to clear cart: " . $stmt->error);
            }
            $stmt->close();

            $conn->commit(); // Commit transaction
            BaseUI::redirectTo('/checkout'); // Redirect to checkout confirmation
        } catch (\Exception $e) {
            $conn->rollback(); // Rollback on error
            error_log("ERROR: Order creation failed: " . $e->getMessage());
            BaseUI::showError("Order creation failed. Please try again.");
        } finally {
            if ($conn) {
                $conn->close();
            }
        }
    }

    /**
     * Displays the details of a specific order.
     */
    public function getOrderDetails() {
        Session::start();

        if (!Session::isLoggedIn()) {
            BaseUI::redirectTo('/login');
            return;
        }

        if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
            BaseUI::showBadRequest("Invalid order ID.");
            return;
        }

        $order_id = intval($_GET['order_id']);
        $user_id = Session::get('user_id');
        $conn = DB::getConnection();

        // Check if database connection is valid ---
        if (!$conn) {
            error_log("ERROR: getOrderDetails - Database connection failed.");
            BaseUI::showError("Database error.");
            return; // Stop execution
        }

        // Fetch order details
        $stmt = $conn->prepare("SELECT o.*, u.user_name FROM order_table o JOIN user_table u ON o.user_id = u.user_id WHERE o.order_id = ? AND o.user_id = ?");

        // Check if statement preparation was successful ---
        if ($stmt === false) {
            error_log("ERROR: getOrderDetails - prepare() for main order failed: " . $conn->error);
            BaseUI::showError("Database error.");
            return; // Stop execution
        }

        $bind_success = $stmt->bind_param("ii", $order_id, $user_id);
        // Check if parameter binding was successful ---
        if ($bind_success === false) {
            error_log("ERROR: getOrderDetails - bind_param() for main order failed: " . $stmt->error);
            BaseUI::showError("Database error.");
            return; // Stop execution
        }

        $exec_success = $stmt->execute();
        // Check if statement execution was successful ---
        if ($exec_success === false) {
            error_log("ERROR: getOrderDetails - execute() for main order failed: " . $stmt->error);
            BaseUI::showError("Database error.");
            return; // Stop execution
        }

        $result = $stmt->get_result();

        error_log("DEBUG: getOrderDetails - Order ID from URL: " . $order_id);
        error_log("DEBUG: getOrderDetails - User ID from Session: " . $user_id);

        if (is_object($result)) {
            error_log("DEBUG: getOrderDetails - Result of get_result() for main order: mysqli_result object");
            error_log("DEBUG: getOrderDetails - Number of rows found for main order: " . $result->num_rows);
        } else {
            error_log("ERROR: getOrderDetails - get_result() for main order returned no valid result object (null or false).");
        }

        if ($result === null || $result->num_rows === 0) {
            BaseUI::showError("Order not found or you do not have permission to view this order.");
            return;
        }
        $order = new OrderEntity($result->fetch_assoc());
        $stmt->close();

        // Fetch shipping address/card details
        $apiKey = getenv('STRIPE_SECRET_KEY') ?: '';
        if (!$apiKey) {
            error_log("ERROR: Stripe secret key not set.");
            http_response_code(500);
            return;
        }
        Stripe::setApiKey($apiKey);
        $cardLast4 = '****'; // Default fallback
        $card_id = $order->getCardId();
        if ($card_id > 0) {
            $stmt = $conn->prepare("SELECT card_number FROM credit_card_table WHERE card_id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $card_id);
                if ($stmt->execute()) {
                    $result = $stmt->get_result();
                    if ($row = $result->fetch_assoc()) {
                        $payment_method_id = $row['card_number'];
                        try {
                            $paymentMethod = PaymentMethod::retrieve($payment_method_id);
                            $card = $paymentMethod->card ?? null;
                            $cardLast4 = ($card && isset($card->last4)) ? $card->last4 : '????';
                        } catch (\Stripe\Exception\ApiErrorException $e) {
                            error_log("Stripe error: " . $e->getMessage());
                            $cardLast4 = '????';
                        }
                    }
                }
                $stmt->close();
            }
        }
        $shippingAddress = null;
        $address_id = $order->getAddressId();
        if ($address_id > 0) {
            $stmt = $conn->prepare("
                SELECT * FROM shipping_address_table 
                WHERE address_id = ?
            ");
            if ($stmt) {
                $stmt->bind_param("i", $address_id);
                if ($stmt->execute()) {
                    $result = $stmt->get_result();
                    if ($row = $result->fetch_assoc()) {
                        $shippingAddress = new ShippingEntity($row);
                    }
                }
                $stmt->close();
            }
        }

        // Fetch order items
        $stmt = $conn->prepare("SELECT * FROM order_item_table WHERE order_id = ?");
        if ($stmt === false) {
            error_log("ERROR: getOrderDetails - prepare() for order items failed: " . $conn->error);
            $orderItems = [];
        } else {
            $bind_items_success = $stmt->bind_param("i", $order_id);
            if ($bind_items_success === false) {
                error_log("ERROR: getOrderDetails - bind_param() for order items failed: " . $stmt->error);
                $orderItems = [];
            } else {
                $exec_items_success = $stmt->execute();
                if ($exec_items_success === false) {
                    error_log("ERROR: getOrderDetails - execute() for order items failed: " . $stmt->error);
                    $orderItems = [];
                } else {
                    $result_items = $stmt->get_result();
                    $orderItems = [];
                    if (is_object($result_items)) {
                        error_log("DEBUG: getOrderDetails - Order items query found " . $result_items->num_rows . " rows.");
                        while ($row = $result_items->fetch_assoc()) {
                            error_log("DEBUG: getOrderDetails - Fetched order item row: " . (json_encode($row) ?: ''));
                            $orderItems[] = new OrderItemEntity($row);
                        }
                    } else {
                        error_log("ERROR: getOrderDetails - get_result() for order items returned no valid result object.");
                    }
                }
            }
            $stmt->close();
        }


        $conn->close(); // Close connection at the end of the request
        OrderUI::viewOrderDetails($order, $orderItems, $cardLast4, $shippingAddress);
    }
}
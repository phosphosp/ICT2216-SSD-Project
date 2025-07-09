<?php
namespace Alimama\Controllers;
use Alimama\Models\DB;
use Alimama\Models\Session;
use Alimama\Models\CartEntity;
use Alimama\Models\ShippingEntity;
use Alimama\Models\PaymentEntity;
use Alimama\Boundary\CartUI;
use Alimama\Boundary\BaseUI;

class CartController {
    public function getCart(): void {
        Session::start();

        if (!Session::isLoggedIn()) {
            BaseUI::redirectTo('/login');
            return;
        }

        $user_id = Session::get('user_id');
        $conn = DB::getConnection();

        // Fetch cart for user
        $stmt = $conn->prepare("
            SELECT 
                c.cart_id,
                c.user_id,
                c.product_id,
                c.product_quantity,
                p.product_name,
                p.product_price
            FROM cart_table c
            JOIN product_table p ON c.product_id = p.product_id
            WHERE c.user_id = ?
        ");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $cartItems = [];
        $totalPrice = 0.0;
        while ($row = $result->fetch_assoc()) {
            $entity = new CartEntity($row);
            $cartItems[] = $entity;
            $totalPrice += (float) $entity->getProductPrice() * (float) $entity->getProductQuantity();
        }
        $stmt->close();

        // Fetch shipping addresses
        $stmt = $conn->prepare("
            SELECT * FROM shipping_address_table WHERE user_id = ?
        ");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $shippingResult = $stmt->get_result();
        $shippingEntities = [];
        while ($row = $shippingResult->fetch_assoc()) {
            $shippingEntities[] = new ShippingEntity($row);
        }
        $stmt->close();

        // Fetch payment methods
        $stripeKey = getenv('STRIPE_SECRET_KEY') ?: '';
        if (!$stripeKey) {
            http_response_code(500);
            echo "Stripe secret key not set.";
            return;
        }
        \Stripe\Stripe::setApiKey($stripeKey);

        $stmt = $conn->prepare("SELECT * FROM credit_card_table WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $paymentResult = $stmt->get_result();
        $paymentEntities = [];

        while ($row = $paymentResult->fetch_assoc()) {
            try {
                // Fetch last 4 digit from Stripe method id
                $paymentMethod = \Stripe\PaymentMethod::retrieve($row['card_number']);
                $card = $paymentMethod->card ?? null;
                $last4 = ($card && isset($card->last4)) ? $card->last4 : '????';
                $row['card_number'] = '**** **** **** ' . $last4;
            } catch (\Stripe\Exception\ApiErrorException $e) {
                // fallback if Stripe fails
                $row['card_number'] = '**** **** **** ????';
            }

            $paymentEntities[] = new PaymentEntity($row);
        }
        $stmt->close();

        // Use CartUI to display the view
        CartUI::viewCart($cartItems, $shippingEntities, $paymentEntities);
    }

    public function addProductToCart(): void {
        Session::start();

        if (!Session::isLoggedIn()) {
            BaseUI::showUnauthorized();
            return;
        }

        // Validate POST input
        if (!isset($_POST['product_id']) || !is_numeric($_POST['product_id'])) {
            BaseUI::showBadRequest("Invalid product ID.");
            return;
        }

        // Validate CSRF Token
        $csrf_token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            exit;
        }

        $product_id = (int) $_POST['product_id'];
        $user_id = Session::get('user_id');
        $conn = DB::getConnection();

        // Check inventory before adding
        $invCheck = $conn->prepare("SELECT product_inventory FROM product_table WHERE product_id = ?");
        $invCheck->bind_param("i", $product_id);
        $invCheck->execute();
        $inventory = null;
        $invCheck->bind_result($inventory);
        $invCheck->fetch();
        $invCheck->close();

        if ($inventory === null || $inventory <= 0) {
            Session::set('flash_success', "This product is out of stock.");
            BaseUI::redirectTo($_SERVER['HTTP_REFERER'] ?? '/products');
            return;
        }

        // Check if product already exists in cart
        $check = $conn->prepare("SELECT product_quantity FROM cart_table WHERE user_id = ? AND product_id = ?");
        $check->bind_param("ii", $user_id, $product_id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            // Already in cart — increment quantity
            $currentQty = 0;
            $check->bind_result($currentQty);
            $check->fetch();
            $newQty = $currentQty + 1;

            // Cap to inventory limit
            if ($newQty > $inventory) {
                $newQty = $inventory;
            }

            $update = $conn->prepare("UPDATE cart_table SET product_quantity = ? WHERE user_id = ? AND product_id = ?");
            $update->bind_param("iii", $newQty, $user_id, $product_id);
            $update->execute();
            $update->close();
        } else {
            // Not in cart — insert new
            $insert = $conn->prepare("INSERT INTO cart_table (user_id, product_id, product_quantity) VALUES (?, ?, 1)");
            $insert->bind_param("ii", $user_id, $product_id);
            $insert->execute();
            $insert->close();
        }

        $check->close();

        // Redirect
        Session::set('flash_success', "Product added to cart successfully.");
        $redirectUrl = $_SERVER['HTTP_REFERER'] ?? '/cart';
        BaseUI::redirectTo($redirectUrl);
        return;
    }

    public function decrementProductQuantity(): void {
        Session::start();

        if (!Session::isLoggedIn()) {
            BaseUI::showUnauthorized();
            return;
        }

        if (!isset($_POST['product_id']) || !is_numeric($_POST['product_id'])) {
            BaseUI::showBadRequest("Invalid product ID.");
            return;
        }

        // Validate CSRF Token
        $csrf_token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            exit;
        }

        $product_id = (int) $_POST['product_id'];
        $user_id = Session::get('user_id');
        $conn = DB::getConnection();

        // Check current quantity
        $stmt = $conn->prepare("SELECT product_quantity FROM cart_table WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 0) {
            $stmt->close();
            BaseUI::showError("Item not found in cart.");
            return;
        }

        $currentQty = 0;
        $stmt->bind_result($currentQty);
        $stmt->fetch();
        $stmt->close();

        if ((int) $currentQty > 1) {
            // Decrease quantity
            $update = $conn->prepare("UPDATE cart_table SET product_quantity = product_quantity - 1 WHERE user_id = ? AND product_id = ?");
            $update->bind_param("ii", $user_id, $product_id);
            $update->execute();
            $update->close();
        } else {
            // Remove item
            $delete = $conn->prepare("DELETE FROM cart_table WHERE user_id = ? AND product_id = ?");
            $delete->bind_param("ii", $user_id, $product_id);
            $delete->execute();
            $delete->close();
        }

        $_SESSION['flash_success'] = "Cart updated.";

        $redirect = $_SERVER['HTTP_REFERER'] ?? '/cart';
        BaseUI::redirectTo($redirect);
        return;
    }

    public function incrementProductQuantity(): void {
        Session::start();

        if (!Session::isLoggedIn()) {
            BaseUI::showUnauthorized();
            return;
        }

        if (!isset($_POST['product_id']) || !is_numeric($_POST['product_id'])) {
            BaseUI::showBadRequest("Invalid product ID.");
            return;
        }

        // Validate CSRF Token
        $csrf_token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            exit;
        }

        $product_id = (int) $_POST['product_id'];
        $user_id = Session::get('user_id');
        $conn = DB::getConnection();

        // Get current quantity in cart and max stock
        $stmt = $conn->prepare("
            SELECT c.product_quantity, p.product_inventory
            FROM cart_table c
            JOIN product_table p ON c.product_id = p.product_id
            WHERE c.user_id = ? AND c.product_id = ?
        ");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $stmt->store_result();

        // Validate if item is available
        if ($stmt->num_rows === 0) {
            $stmt->close();
            BaseUI::showError("Item not found in cart.");
            return;
        }
        $currentQty = 0;
        $maxStock = 0;
        $stmt->bind_result($currentQty, $maxStock);
        $stmt->fetch();
        $stmt->close();

        // Prevent increment if stock is 0
        if ($maxStock <= 0) {
            $_SESSION['flash_success'] = "This item is currently out of stock.";
            $delete = $conn->prepare("DELETE FROM cart_table WHERE user_id = ? AND product_id = ?");
            $delete->bind_param("ii", $user_id, $product_id);
            $delete->execute();
            $delete->close();
            BaseUI::redirectTo('/cart');
            return;
        }

        // Validate if quantity > max stock
        if ($currentQty >= $maxStock) {
            $_SESSION['flash_success'] = "You have reached the maximum stock for this item.";
            $update = $conn->prepare("UPDATE cart_table SET product_quantity = ? WHERE user_id = ? AND product_id = ?");
            $update->bind_param("iii", $maxStock, $user_id, $product_id);
            $update->execute();
            $update->close();
        } else {
            $update = $conn->prepare("UPDATE cart_table SET product_quantity = product_quantity + 1 WHERE user_id = ? AND product_id = ?");
            $update->bind_param("ii", $user_id, $product_id);
            $update->execute();
            $update->close();

            $_SESSION['flash_success'] = "Cart updated.";
        }

        $redirect = $_SERVER['HTTP_REFERER'] ?? '/cart';
        BaseUI::redirectTo($redirect);
        return;
    }

    public function deleteProductFromCart(): void {
        Session::start();

        if (!Session::isLoggedIn()) {
            BaseUI::showUnauthorized();
            return;
        }

        if (!isset($_POST['product_id']) || !is_numeric($_POST['product_id'])) {
            BaseUI::showBadRequest("Invalid product ID.");
            return;
        }

        // Validate CSRF Token
        $csrf_token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            exit;
        }

        $product_id = (int) $_POST['product_id'];
        $user_id = Session::get('user_id');
        $conn = DB::getConnection();

        $stmt = $conn->prepare("DELETE FROM cart_table WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $stmt->close();

        $_SESSION['flash_success'] = "Item removed from cart.";

        $redirect = $_SERVER['HTTP_REFERER'] ?? '/cart';
        BaseUI::redirectTo($redirect);
        return;
    }
}
?>
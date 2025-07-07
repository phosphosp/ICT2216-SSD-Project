<?php
namespace Alimama\Controllers;

use Alimama\Models\DB;
use Alimama\Models\Session;
use Alimama\Boundary\BaseUI;
use Stripe\Stripe;
use Stripe\PaymentMethod;
use Stripe\Exception;

class PaymentController {
    public function addPayment() {
        Session::start();

        if (!Session::isLoggedIn()) {
            http_response_code(401);
            echo "Unauthorized";
            return;
        }

        $user_id = Session::get('user_id');

        // Parse JSON input
        $rawInput = file_get_contents('php://input');
        if ($rawInput === false) {
            http_response_code(400);
            echo "Failed to read input.";
            return;
        }

        $data = json_decode($rawInput, true);
        if (!is_array($data)) {
            http_response_code(400);
            echo "Invalid JSON input.";
            return;
        }

        $required = ['stripe_payment_method_id', 'stripe_customer_id'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                http_response_code(400);
                echo "Missing required field: $field";
                return;
            }
        }

        $paymentMethodId = trim((string)($data['stripe_payment_method_id'] ?? ''));
        $stripeCustomerId = trim((string)($data['stripe_customer_id'] ?? ''));
        $csrf_token = $data['csrf_token'] ?? '';

        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            exit;
        }

        // Initialize Stripe
        $apiKey = getenv('STRIPE_SECRET_KEY') ?: '';
        if (!$apiKey) {
            http_response_code(500);
            echo "Stripe secret key not set.";
            return;
        }
        Stripe::setApiKey($apiKey);

        try {
            // Fetch PaymentMethod details from Stripe
            $paymentMethod = PaymentMethod::retrieve($paymentMethodId);

            if ($paymentMethod->customer !== $stripeCustomerId) {
                http_response_code(403);
                echo "Stripe customer ID mismatch.";
                return;
            }

            $card = $paymentMethod->card;
            if ($card === null) {
                http_response_code(400);
                echo "No card details found.";
                return;
            }
            $cardType = ucfirst((string)($card->brand ?? '')); // Visa, Mastercard, etc.
            $expMonth = isset($card->exp_month) ? (int)$card->exp_month : 0;
            $expYear = isset($card->exp_year) ? (int)$card->exp_year : 0;
            $cardExp = sprintf('%02d/%02d', $expMonth, $expYear % 100); // MM/YY
            $cardName = $paymentMethod->billing_details->name ?? '';

            if (empty($cardName) || !preg_match('/^[a-zA-Z\s]+$/', $cardName)) {
                http_response_code(400);
                echo "Cardholder name is required and must be alphabetic.";
                return;
            }

            // Store to DB
            $conn = DB::getConnection();
            $stmt = $conn->prepare("
                INSERT INTO credit_card_table (user_id, card_type, card_name, card_number, card_expiry)
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "issss",
                $user_id,
                $cardType,
                $cardName,
                $paymentMethodId,  // Stored in "card_number" field
                $cardExp
            );

            if ($stmt->execute()) {
                http_response_code(201);
                echo "Payment method saved via Stripe.";
            } else {
                http_response_code(500);
                echo "Failed to save payment method.";
            }

        } catch (Exception\ApiErrorException $e) {
            http_response_code(500);
            echo "Stripe error: " . $e->getMessage();
            return;
        }
    }


    public function updatePayment() {
        Session::start();

        if (!Session::isLoggedIn()) {
            http_response_code(401);
            echo "Unauthorized";
            return;
        }

        $user_id = Session::get('user_id');

        $rawInput = file_get_contents('php://input');
        if (!$rawInput) {
            http_response_code(400);
            echo "Missing request body.";
            return;
        }

        $data = json_decode($rawInput, true);
        if (!is_array($data)) {
            http_response_code(400);
            echo "Invalid JSON.";
            return;
        }

        $card_id = (int)($data['card_id'] ?? 0);
        $paymentMethodId = $data['stripe_payment_method_id'] ?? '';
        $customerId = $data['stripe_customer_id'] ?? '';
        $csrf_token = $data['csrf_token'] ?? '';

        if (!$card_id || !$paymentMethodId || !$customerId || !$csrf_token) {
            http_response_code(400);
            echo "Missing required fields.";
            return;
        }

        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            exit;
        }

        $conn = DB::getConnection();

        // Ensure the card belongs to this user
        $stmt = $conn->prepare("SELECT user_id FROM credit_card_table WHERE card_id = ?");
        $stmt->bind_param("i", $card_id);
        $stmt->execute();
        $owner_id = null;
        $stmt->bind_result($owner_id);
        if (!$stmt->fetch() || (int)$owner_id !== (int)$user_id) {
            http_response_code(403);
            echo "Unauthorized card access.";
            return;
        }
        $stmt->close();

        // Fetch metadata from Stripe
        try {
            $apiKey = getenv('STRIPE_SECRET_KEY') ?: '';
            if (!$apiKey) {
                http_response_code(500);
                echo "Stripe secret key not set.";
                return;
            }
            Stripe::setApiKey($apiKey);
            $paymentMethod = PaymentMethod::retrieve($paymentMethodId);

            if ($paymentMethod->customer !== $customerId) {
                http_response_code(403);
                echo "Payment method does not belong to customer.";
                return;
            }

            $card = $paymentMethod->card;
            if ($card === null) {
                http_response_code(400);
                echo "No card details found.";
                return;
            }
            $cardType = ucfirst($card->brand);
            $cardExp = sprintf('%02d/%02d', $card->exp_month, $card->exp_year % 100);
            $cardName = $paymentMethod->billing_details->name ?? '';

            if (empty($cardName)) {
                http_response_code(400);
                echo "Cardholder name is required.";
                return;
            }

            // Update DB
            $stmt = $conn->prepare("UPDATE credit_card_table SET card_name = ?, card_number = ?, card_type = ?, card_expiry = ? WHERE card_id = ?");
            $stmt->bind_param("ssssi", $cardName, $paymentMethodId, $cardType, $cardExp, $card_id);

            if ($stmt->execute()) {
                http_response_code(200);
                echo "Card updated.";
            } else {
                http_response_code(500);
                echo "Database update failed.";
            }

            $stmt->close();

        } catch (\Stripe\Exception\ApiErrorException $e) {
            http_response_code(500);
            echo "Stripe error: " . $e->getMessage();
            return;
        }
    }

    public function deletePayment() {
        Session::start();

        if (!Session::isLoggedIn()) {
            http_response_code(401);
            echo "Unauthorized";
            return;
        }

        $user_id = Session::get('user_id');
        $rawInput = file_get_contents('php://input');

        if ($rawInput === false) {
            http_response_code(400);
            echo "Failed to read input.";
            return;
        }

        $data = json_decode($rawInput, true);
        if (!is_array($data)) {
            http_response_code(400);
            echo "Invalid JSON input.";
            return;
        }

        $card_id = (int)($data['card_id'] ?? 0);
        $csrf_token = isset($data['csrf_token']) && is_string($data['csrf_token']) ? $data['csrf_token'] : null;

        // Validate CSRF Token
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            exit;
        }

        if (!$card_id) {
            http_response_code(400);
            echo "Missing card ID.";
            return;
        }

        $conn = DB::getConnection();

        // Check ownership
        $stmt = $conn->prepare("SELECT user_id FROM credit_card_table WHERE card_id = ?");
        $stmt->bind_param("i", $card_id);
        $stmt->execute();
        $owner_id = null;
        $stmt->bind_result($owner_id);
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo "Card not found.";
            return;
        }
        if ((int)$owner_id !== (int)$user_id) {
            http_response_code(403);
            echo "You do not own this card.";
            return;
        }
        $stmt->close();

        // Fetch Stripe payment_method_id first (stored as card_number)
        $stmt = $conn->prepare("SELECT card_number FROM credit_card_table WHERE card_id = ? AND user_id = ?");
        $stmt->bind_param("ii", $card_id, $user_id);
        $stmt->execute();
        $paymentMethodId = null;
        $stmt->bind_result($paymentMethodId);
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo "Card not found or does not belong to user.";
            return;
        }
        $stmt->close();

        // Detach the card from Stripe
        try {
            $apiKey = getenv('STRIPE_SECRET_KEY') ?: '';
            if (!$apiKey) {
                http_response_code(500);
                echo "Stripe secret key not set.";
                return;
            }
            Stripe::setApiKey($apiKey);
            $pm = PaymentMethod::retrieve($paymentMethodId);
            $pm->detach();
        } catch (\Stripe\Exception\ApiErrorException $e) {
            BaseUI::showError("Stripe detach failed: " . $e->getMessage());
            exit;
        }

        // Delete from local DB
        $stmt = $conn->prepare("DELETE FROM credit_card_table WHERE card_id = ?");
        $stmt->bind_param("i", $card_id);

        if ($stmt->execute()) {
            http_response_code(200);
            echo "Card deleted.";
        } else {
            http_response_code(500);
            echo "Failed to delete card.";
        }

        $stmt->close();
    }
}
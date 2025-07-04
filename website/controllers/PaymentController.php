<?php
namespace Alimama\Controllers;

use Alimama\Models\DB;
use Alimama\Models\Session;
use Alimama\Boundary\BaseUI;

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

        $required = ['card_number', 'card_expiry', 'card_type'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                http_response_code(400);
                echo "Missing required field: $field";
                return;
            }
        }

        $card_number = isset($data['card_number']) ? preg_replace('/\D/', '', (string) $data['card_number']) : ''; // digits only
        $card_expiry = trim((string)($data['card_expiry'] ?? ''));
        $card_type = trim((string)($data['card_type'] ?? ''));
        $card_name = trim((string)($data['card_name'] ?? ''));
        $csrf_token = isset($data['csrf_token']) && is_string($data['csrf_token']) ? $data['csrf_token'] : null;

        if ($card_number === null || $card_number === '') {
            http_response_code(400);
            echo "Card number is missing or invalid.";
            return;
        }

        // Validate CSRF Token
            if (!Session::validateCsrfToken($csrf_token)) {
                BaseUI::showError("Invalid CSRF token.");
                exit;
            }

        // Validate format
        if (!preg_match('/^\d{15,16}$/', $card_number)) {
            http_response_code(400);
            echo "Invalid card number format.";
            return;
        }
        if (!preg_match('/^\d{2}\/\d{2}$/', $card_expiry)) {
            http_response_code(400);
            echo "Invalid expiry format. Use MM/YY.";
            return;
        }

        // Validate card name
        if (!preg_match('/^[a-zA-Z\s]+$/', $card_name)) {
            http_response_code(400);
            echo "Invalid card name. Only letters and spaces are allowed.";
            return;
        }

        // Validate card number against card type
        if (
            ($card_type === 'Visa' && !preg_match('/^4[0-9]{12}(?:[0-9]{3})?$/', $card_number)) ||
            ($card_type === 'MasterCard' && !preg_match('/^5[1-5][0-9]{14}$/', $card_number)) ||
            ($card_type === 'American Express' && !preg_match('/^3[47][0-9]{13}$/', $card_number)) ||
            ($card_type === 'Discover' && !preg_match('/^6(?:011|5[0-9]{2})[0-9]{12}$/', $card_number))
        ) {
            http_response_code(400);
            echo "Card number does not match selected card type.";
            return;
        }

        // Check if card is expired
        if (strpos($card_expiry, '/') === false) {
            http_response_code(400);
            echo "Invalid expiry format. Use MM/YY.";
            return;
        }
        list($month, $year) = explode('/', $card_expiry);
        $currentYear = (int) date('y'); // last two digits
        $currentMonth = (int) date('m');

        $expMonth = (int) $month;
        $expYear = (int) $year;

        if ($expYear < $currentYear || ($expYear === $currentYear && $expMonth < $currentMonth)) {
            http_response_code(400);
            echo "Card is expired.";
            return;
        }

        $conn = DB::getConnection();

        // Encrypt card number
        $secretKey = getenv('SECRET_KEY');
        if ($secretKey === false) {
            http_response_code(500);
            echo "Encryption key is missing.";
            return;
        }
        $key = sodium_hex2bin($secretKey);

        if ($card_number === null || $card_number === '') {
            http_response_code(400);
            echo "Card number is required for encryption.";
            return;
        }

        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $ciphertext = sodium_crypto_secretbox($card_number, $nonce, $key);
        $encrypted_card_number = base64_encode($nonce . $ciphertext);

        $stmt = $conn->prepare("
            INSERT INTO credit_card_table (user_id, card_type, card_name, card_number, card_expiry)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("issss", $user_id, $card_type, $card_name, $encrypted_card_number, $card_expiry);

        if ($stmt->execute()) {
            http_response_code(201);
            echo "Payment method added.";
        } else {
            http_response_code(500);
            echo "Failed to save payment method.";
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

        // Read JSON input from PUT request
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

        if (!$data) {
            http_response_code(400);
            echo "Invalid JSON input.";
            return;
        }

        $card_id = (int) ($data['card_id'] ?? 0);
        $card_number = isset($data['card_number']) ? preg_replace('/\D/', '', (string) $data['card_number']) : '';
        $card_expiry = trim((string)($data['card_expiry'] ?? ''));
        $card_type = trim((string)($data['card_type'] ?? ''));
        $card_name = trim((string)($data['card_name'] ?? ''));
        $csrf_token = isset($data['csrf_token']) && is_string($data['csrf_token']) ? $data['csrf_token'] : null;

        // Validate CSRF Token
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            exit;
        }

        // Validate required fields
        if (!$card_id || !$card_name || !$card_number || !$card_expiry || !$card_type) {
            http_response_code(400);
            echo "All fields are required.";
            return;
        }

        // Validate card name
        if (!preg_match('/^[a-zA-Z\s]+$/', $card_name)) {
            http_response_code(400);
            echo "Invalid card name. Only letters and spaces are allowed.";
            return;
        }

        // Validate card number and card expiry format
        if (!preg_match('/^\d{15,16}$/', $card_number)) {
            http_response_code(400);
            echo "Invalid card number format.";
            return;
        }
        if (!preg_match('/^\d{2}\/\d{2}$/', $card_expiry)) {
            http_response_code(400);
            echo "Invalid expiry format. Use MM/YY.";
            return;
        }

        // Check if card is expired
        if (strpos($card_expiry, '/') === false) {
            http_response_code(400);
            echo "Invalid expiry format. Use MM/YY.";
            return;
        }
        list($month, $year) = explode('/', $card_expiry);
        $currentYear = (int) date('y'); // last two digits
        $currentMonth = (int) date('m');

        $expMonth = (int) $month;
        $expYear = (int) $year;

        if ($expYear < $currentYear || ($expYear === $currentYear && $expMonth < $currentMonth)) {
            http_response_code(400);
            echo "Card is expired.";
            return;
        }

        // Validate card number matches type
        if (
            ($card_type === 'Visa' && !preg_match('/^4[0-9]{12}(?:[0-9]{3})?$/', $card_number)) ||
            ($card_type === 'MasterCard' && !preg_match('/^5[1-5][0-9]{14}$/', $card_number)) ||
            ($card_type === 'American Express' && !preg_match('/^3[47][0-9]{13}$/', $card_number)) ||
            ($card_type === 'Discover' && !preg_match('/^6(?:011|5[0-9]{2})[0-9]{12}$/', $card_number))
        ) {
            http_response_code(400);
            echo "Card number does not match selected card type.";
            return;
        }

        // Validate ownership
        $conn = DB::getConnection();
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
        $stmt->close();

        if ((int)$owner_id !== (int)$user_id) {
            http_response_code(403);
            echo "You do not own this card.";
            return;
        }

        // Encrypt card number
        $secretKey = getenv('SECRET_KEY');
        if ($secretKey === false) {
            http_response_code(500);
            echo "Encryption key is missing.";
            return;
        }
        $key = sodium_hex2bin($secretKey);
        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $ciphertext = sodium_crypto_secretbox($card_number, $nonce, $key);
        $encrypted_card_number = base64_encode($nonce . $ciphertext);

        // Update card
        $stmt = $conn->prepare("UPDATE credit_card_table SET card_name = ?, card_number = ?, card_expiry = ?, card_type = ? WHERE card_id = ?");
        $stmt->bind_param("ssssi", $card_name, $encrypted_card_number, $card_expiry, $card_type, $card_id);
        if ($stmt->execute()) {
            http_response_code(200);
            echo "Payment method updated.";
        } else {
            http_response_code(500);
            echo "Failed to update payment method.";
        }
        $stmt->close();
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

        // Delete card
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
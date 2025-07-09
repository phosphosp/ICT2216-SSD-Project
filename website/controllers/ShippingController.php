<?php
namespace Alimama\Controllers;
use Alimama\Models\DB;
use Alimama\Models\Session;
use Alimama\Models\UserEntity;
use Alimama\Boundary\BaseUI;

class ShippingController {
    private $conn;

    public function __construct() {
        $conn = DB::getConnection();
        $this->conn = $conn;
    }

    public function getShipping() {

    }

    public function addShipping() {
        Session::start();
        $user_id = Session::get('user_id');

        $rawInput = file_get_contents('php://input');

        if ($rawInput === false) {
            http_response_code(400);
            echo "Failed to read input.";
            return;
        }

        $data = json_decode($rawInput, true);

        if (!is_array($data) || !is_int($user_id) || $user_id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing user or invalid data']);
            return;
        }

        // Validate CSRF token
        $csrf_token = $data['csrf_token'] ?? '';
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError('Invalid CSRF Token.');
            exit;
        }

        $address_name = $data['address_name'] ?? '';
        $address = $data['address'] ?? '';
        $unit_number = $data['unit_number'] ?? '';
        $postal_code = $data['postal_code'] ?? '';

        $stmt = $this->conn->prepare("
            INSERT INTO shipping_address_table (user_id, address_name, address, unit_number, postal_code)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("issss", $user_id, $address_name, $address, $unit_number, $postal_code);

        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to add address']);
        }
    }

    public function updateShipping() {
        Session::start();
        $user_id = Session::get('user_id');

        $rawInput = file_get_contents('php://input');

        // Validate inputs
        if ($rawInput === false) {
            http_response_code(400);
            echo "Failed to read input.";
            return;
        }

        $data = json_decode($rawInput, true);

        // Validate user/address id
        $address_id = $data['address_id'] ?? null;
        if (!is_int($user_id) || $user_id <= 0 || !is_int($address_id) || $address_id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid address id.']);
            return;
        }

        // Validate CSRF token
        $csrf_token = $data['csrf_token'] ?? '';
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError('Invalid CSRF Token.');
            exit;
        }

        $address_name = $data['address_name'] ?? '';
        $address = $data['address'] ?? '';
        $unit_number = $data['unit_number'] ?? '';
        $postal_code = $data['postal_code'] ?? '';

        $stmt = $this->conn->prepare("
            UPDATE shipping_address_table
            SET address_name = ?, address = ?, unit_number = ?, postal_code = ?
            WHERE address_id = ? AND user_id = ?
        ");
        $stmt->bind_param("ssssii", $address_name, $address, $unit_number, $postal_code, $address_id, $user_id);

        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['success' => true]);
        } else {
            BaseUI::showError("Failed to update address");
        }
    }

    public function deleteShipping() {
        Session::start();
        $user_id = Session::get('user_id');

        $rawInput = file_get_contents('php://input');

        // Validate inputs
        if ($rawInput === false) {
            http_response_code(400);
            echo "Failed to read input.";
            return;
        }

        $data = json_decode($rawInput, true);

        // Validate user/address id
        $address_id = $data['address_id'] ?? null;
        if (!is_int($user_id) || $user_id <= 0 || !is_int($address_id) || $address_id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing user or address ID']);
            return;
        }

        // Validate CSRF token
        $csrf_token = $data['csrf_token'] ?? '';
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError('Invalid CSRF Token.');
            exit;
        }

        $stmt = $this->conn->prepare("
            DELETE FROM shipping_address_table
            WHERE address_id = ? AND user_id = ?
        ");
        $stmt->bind_param("ii", $address_id, $user_id);

        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete address']);
        }
    }
}
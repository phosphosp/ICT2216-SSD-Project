<?php
namespace Alimama\Controllers;
use Alimama\Models\DB;
use Alimama\Models\Session;
use Alimama\Models\ShippingEntity;
use Alimama\Models\UserEntity;
use Alimama\Models\PaymentEntity;
use Alimama\Boundary\UserPageUI;
use Alimama\Boundary\BaseUI;
use Stripe\Stripe;
use Stripe\Customer;
use Stripe\SetupIntent;
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;
use mysqli_sql_exception;

class UserController {
    private $conn;

    public function __construct() {
        $conn = DB::getConnection();
        $this->conn = $conn;
    }

    public function registerUser() {
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = isset($_POST['user_name']) && is_string($_POST['user_name']) ? trim((string)$_POST['user_name']) : '';
            $email = isset($_POST['email']) && is_string($_POST['email']) ? trim((string)$_POST['email']) : '';
            $contactnumber = isset($_POST['contactnumber']) && is_string($_POST['contactnumber']) ? trim((string)$_POST['contactnumber']) : '';
            $password_raw = isset($_POST['password']) && is_string($_POST['password']) ? (string)$_POST['password'] : '';
            $password = password_hash($password_raw, PASSWORD_DEFAULT);

            // Validate email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                BaseUI::showError("Invalid email address.");
                return;
            }

            // Validate contact number (digits only)
            if (!ctype_digit($contactnumber) || strlen($contactnumber) !== 8) {
                BaseUI::showError("Contact number must be exactly 8 digits.");
                return;
            }

            // Validate required fields (optional)
            if ($username === '' || $password_raw === '') {
                BaseUI::showError("Username and password are required.");
                return;
            }

            // Password strength check (min 8 chars, 1 lowercase, 1 uppercase)
            if (
                strlen($password_raw) < 8 ||
                !preg_match('/[a-z]/', $password_raw) ||
                !preg_match('/[A-Z]/', $password_raw)
            ) {
                BaseUI::showError("Password must be at least 8 characters long and include both uppercase and lowercase letters.");
                return;
            }

            // Create Stripe Customer ID
            $apiKey = getenv('STRIPE_SECRET_KEY') ?: '';
            if (!$apiKey) {
                BaseUI::showError("Registration failed.");
                return;
            }
            Stripe::setApiKey($apiKey);
            $customer = Customer::create([
                'email' => $email
            ]);

            try {
                $stmt = $this->conn->prepare("INSERT INTO user_table (user_name, email, password, contact_number, stripe_id) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $username, $email, $password, $contactnumber, $customer->id);
                $stmt->execute();

                BaseUI::redirectTo('/login');
            } catch (mysqli_sql_exception $e) {
                if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                    BaseUI::showError("That username or email is already taken.");
                } else {
                    BaseUI::showError("Registration failed.");
                }
            }
        } else {
            UserPageUI::showRegisterForm();
            return;
        }
    }


    public function loginUser() {
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = isset($_POST['user_name']) && is_string($_POST['user_name']) ? trim((string)$_POST['user_name']) : '';
            $password = isset($_POST['password']) && is_string($_POST['password']) ? (string)$_POST['password'] : '';

            $stmt = $this->conn->prepare("SELECT user_id, user_name, password, profile_pic FROM user_table WHERE user_name = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    Session::start();

                    // force create new session ID & delete old one
                    session_regenerate_id(true);

                    // refresh the session cookie's lifetime
                    $params = session_get_cookie_params();
                    setcookie(
                        session_name() ?: 'PHPSESSID',
                        session_id() ?: '',
                        time() + 86400, // 1 day expiry
                        $params['path'] ?? '/',
                        $params['domain'] ?? '',
                        $params['secure'] ?? false,
                        $params['httponly'] ?? true
                    );

                    Session::set('logged_in', true);
                    Session::set('user_id', $user['user_id']);
                    Session::set('user_name', $user['user_name']);
                    Session::set('profile_pic', $user['profile_pic']);
                    BaseUI::redirectTo('/');
                } else {
                    BaseUI::showError("Invalid credentials.", 401);
                }
            } else {
                BaseUI::showError("User not found.");
            }
        } else {
            // Show login form using UserPageUI
            UserPageUI::showLoginForm();
            return;
        }
    }

    public function logout() {
        Session::destroy();
        BaseUI::redirectTo('/login');
    }

    public function updateUser() {
        if (!Session::isLoggedIn()) {
            BaseUI::redirectTo('/login');
        }

        $user_id = Session::get('user_id');

        // Handle update DB logic
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate CSRF Token
            $csrf_token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
            if (!Session::validateCsrfToken($csrf_token)) {
                BaseUI::showError("Invalid CSRF token.");
                exit;
            }
            $this->handleProfileUpdate($user_id);
        }

        // Get information on logged-in user
        $user = $this->getUserInfo($user_id);
        // Get shipping entities
        $shippingEntities = $this->getShippingAddresses($user_id);
        // Get Stripe client secret and customer_id
        [$clientSecret, $customerId] = $this->getStripeIntentAndCustomer($user_id);
        // Get payment entities
        $paymentEntities = $this->getUserCards($user_id);

        UserPageUI::displayUserInfo($user, $shippingEntities, $clientSecret, $customerId, $paymentEntities);
    }

    private function handleProfileUpdate(int $user_id): void {
        $fields = [];
        $types = '';
        $params = [];

        $new_username = isset($_POST['user_name']) && is_string($_POST['user_name']) ? trim($_POST['user_name']) : '';
        $new_email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
        $new_contact = isset($_POST['contactnumber']) && is_string($_POST['contactnumber']) ? trim($_POST['contactnumber']) : '';

        // Validate 8-digit contact number
        if ($new_contact !== '') {
            if (!ctype_digit($new_contact) || strlen($new_contact) !== 8) {
                BaseUI::showError("Contact number must be exactly 8 digits.");
                exit;
            }
            $fields[] = 'contact_number = ?';
            $types .= 's';
            $params[] = $new_contact;
        }

        // Validate email
        if ($new_email !== '') {
            if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
                BaseUI::showError("Invalid email address.");
                exit;
            }
            $fields[] = 'email = ?';
            $types .= 's';
            $params[] = $new_email;
        }

        if ($new_username !== '') {
            $fields[] = 'user_name = ?';
            $types .= 's';
            $params[] = $new_username;
        }

        if ($new_email !== '') {
            $fields[] = 'email = ?';
            $types .= 's';
            $params[] = $new_email;
        }

        if ($new_contact !== '') {
            $fields[] = 'contact_number = ?';
            $types .= 's';
            $params[] = $new_contact;
        }

        // Handle profile picture upload
        $profile_pic_path = null;
        if (isset($_FILES['pic']) && $_FILES['pic']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../assets/profilepic/';
            // Allowed extensions and MIME types
            $allowed_extensions = ['jpg', 'jpeg', 'png'];
            $allowed_mime_types = ['image/jpeg', 'image/png'];
            // Extract extension and validate
            $ext = strtolower(pathinfo($_FILES['pic']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed_extensions)) {
                BaseUI::showError("Invalid file extension.");
                exit;
            }
            // Check MIME type using finfo
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['pic']['tmp_name']);
            if (!in_array($mime, $allowed_mime_types)) {
                BaseUI::showError("Invalid file extension.");
                exit;
            }
            // Check if it's a real image
            if (!getimagesize($_FILES['pic']['tmp_name'])) {
                BaseUI::showError("Invalid file extension.");
                exit;
            }
            // Generate secure UUID filename
            $uuid = bin2hex(random_bytes(16));
            $filename = $uuid . '.' . $ext;
            $target_path = $upload_dir . $filename;
            $web_path = '/assets/profilepic/' . $filename;
            // Move the file securely
            if (move_uploaded_file($_FILES['pic']['tmp_name'], $target_path)) {
                $profile_pic_path = $web_path;
                $fields[] = 'profile_pic = ?';
                $types .= 's';
                $params[] = $profile_pic_path;
            } else {
                BaseUI::showError("Failed to upload profile picture.");
                exit;
            }
        }

        // If no fields to update, skip
        if (empty($fields)) {
            return;
        }

        $params[] = $user_id;
        $types .= 'i';

        $sql = "UPDATE user_table SET " . implode(', ', $fields) . " WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);

        if ($stmt->execute()) {
            if ($new_username !== '') {
                Session::set('user_name', $new_username);
            }
            if ($profile_pic_path) {
                Session::set('profile_pic', $profile_pic_path);
            }
        } else {
            BaseUI::showError("Update failed.");
            exit;
        }
    }

    private function getUserInfo(int $user_id): UserEntity {
        $stmt = $this->conn->prepare("SELECT * FROM user_table WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return new UserEntity($result->fetch_assoc());
    }

    private function getShippingAddresses(int $user_id): array {
        $stmt = $this->conn->prepare("SELECT * FROM shipping_address_table WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $shippingEntities = [];
        while ($row = $result->fetch_assoc()) {
            $shippingEntities[] = new ShippingEntity($row);
        }
        return $shippingEntities;
    }

    private function getStripeIntentAndCustomer(int $user_id): array {
        $apiKey = getenv('STRIPE_SECRET_KEY') ?: '';
        if (!$apiKey) {
            http_response_code(500);
            echo "Stripe secret key not set.";
            return ['', ''];
        }
        Stripe::setApiKey($apiKey);
        $conn = DB::getConnection();

        $stmt = $conn->prepare("SELECT stripe_id FROM user_table WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stripeCustomerId = null;
        $stmt->bind_result($stripeCustomerId);
        $stmt->fetch();
        if (empty($stripeCustomerId)) {
            http_response_code(500);
            echo "Stripe customer ID not found.";
            return ['', ''];
        }
        $stmt->close();

        $setupIntent = SetupIntent::create(['customer' => $stripeCustomerId]);
        return [$setupIntent->client_secret, $stripeCustomerId];
    }

    private function getUserCards(int $user_id): array {
        $apiKey = getenv('STRIPE_SECRET_KEY') ?: '';
        if (!$apiKey) {
            http_response_code(500);
            echo "Stripe secret key not set.";
            return [];
        }
        Stripe::setApiKey($apiKey);
        $conn = DB::getConnection();

        $stmt = $conn->prepare("SELECT card_id, card_name, card_type, card_number, card_expiry FROM credit_card_table WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $paymentEntities = [];
        while ($row = $result->fetch_assoc()) {
            try {
                $paymentMethod = PaymentMethod::retrieve($row['card_number']);
                $card = $paymentMethod->card ?? null;
                $last4 = ($card && isset($card->last4)) ? $card->last4 : '????';
                $row['card_number'] = '**** **** **** ' . $last4;
            } catch (\Stripe\Exception\ApiErrorException $e) {
                $row['card_number'] = '**** **** **** ????';
            }
            $paymentEntities[] = new PaymentEntity($row);
        }
        $stmt->close();
        return $paymentEntities;
    }

    public function deleteUser() {
        Session::start();

        // Only allow POST
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            BaseUI::showError("Method Not Allowed", 405);
            return;
        }
        $user_id = isset($_POST['user_id']) && is_numeric($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
        $input_password = isset($_POST['password']) && is_string($_POST['password']) ? (string)$_POST['password'] : '';
        $csrf_token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;

        // Ensure user is logged in and matches session
        if (!Session::get('user_id') || $user_id !== Session::get('user_id')) {
            BaseUI::showUnauthorized();
            return;
        }

        // Validate CSRF Token
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            exit;
        }

        // Fetch hashed password from DB
        $stmt = $this->conn->prepare("SELECT password FROM user_table WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows !== 1) {
            BaseUI::showError("User not found");
            return;
        }

        $user = $result->fetch_assoc();
        $hashed_password = $user['password'];

        // Verify password
        if (!password_verify($input_password, $hashed_password)) {
            BaseUI::showError("Invalid password.", 401);
            return;
        }

        // Proceed with deletion
        $delete_stmt = $this->conn->prepare("DELETE FROM user_table WHERE user_id = ?");
        $delete_stmt->bind_param("i", $user_id);

        if ($delete_stmt->execute()) {
            Session::destroy();
            BaseUI::redirectTo('/login?deleted=1');

        } else {
            BaseUI::showError("Failed to delete user");
        }
    }
    
    public function changePassword() {
        Session::start();
        header('Content-Type: application/json');

        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["success" => false, "message" => "Method Not Allowed"]);
            exit;
        }

        $rawInput = file_get_contents("php://input") ?: '';
        $input = json_decode($rawInput, true) ?? [];

        // Extract fields
        $user_id = (int)($input['user_id'] ?? 0);
        $current_password = trim($input['current_password'] ?? '');
        $new_password = trim($input['new_password'] ?? '');
        $confirm_new_password = trim($input['confirm_new_password'] ?? '');
        $csrf_token = isset($input['csrf_token']) && is_string($input['csrf_token']) ? $input['csrf_token'] : null;

        // Validate CSRF Token
        if (!Session::validateCsrfToken($csrf_token)) {
            http_response_code(403);
            echo json_encode(["success" => false, "message" => "Invalid CSRF token."]);
            exit;
        }

        // Validate user authorization
        if (!Session::get('user_id') || $user_id !== Session::get('user_id')) {
            http_response_code(403);
            echo json_encode(["success" => false, "message" => "Unauthorized action."]);
            exit;
        }
        if (empty($current_password) || empty($new_password) || empty($confirm_new_password)) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "All fields are required."]);
            exit;
        }
        if ($new_password !== $confirm_new_password) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "New password and confirmation do not match."]);
            exit;
        }

        // Validate new password strength
        if (
            strlen($new_password) < 8 ||
            !preg_match('/[a-z]/', $new_password) ||
            !preg_match('/[A-Z]/', $new_password)
        ) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Password must be at least 8 characters long and include both uppercase and lowercase letters."
            ]);
            exit;
        }

        // Perform DB query
        $stmt = $this->conn->prepare("SELECT password FROM user_table WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows !== 1) {
            http_response_code(404);
            echo json_encode(["success" => false, "message" => "User not found."]);
            exit;
        }

        $user = $result->fetch_assoc();
        if (!password_verify($current_password, $user['password'])) {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Current password is incorrect."]);
            exit;
        }

        $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_stmt = $this->conn->prepare("UPDATE user_table SET password = ? WHERE user_id = ?");
        $update_stmt->bind_param("si", $new_hashed_password, $user_id);

        if ($update_stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Password changed successfully."]);
        } else {
            echo json_encode(["success" => false, "message" => "Update failed."]);
        }
    }
}
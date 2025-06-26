<?php
namespace Alimama\Controllers;
use Alimama\Models\DB;
use Alimama\Models\Session;
use Alimama\Models\ShippingEntity;
use Alimama\Models\UserEntity;
use Alimama\Models\PaymentEntity;

class UserController {
    private $conn;

    public function __construct() {
        $conn = DB::getConnection();
        $this->conn = $conn;
    }

    public function registerUser() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['user_name']);
            $email = trim($_POST['email']);
            $contactnumber = trim($_POST['contactnumber']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $stmt = $this->conn->prepare("INSERT INTO user_table (user_name, email, password, contact_number) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $password, $contactnumber);

            if ($stmt->execute()) {
                header("Location: /login");
                exit;
            } else {
                $error = "Registration failed: " . $stmt->error;
            }
        } else {
            // Show registration form
            require __DIR__ . '/../views/register.php';
            return;
        }
    }

    public function loginUser() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['user_name']);
            $password = $_POST['password'];

            $stmt = $this->conn->prepare("SELECT user_id, user_name, password, profile_pic FROM user_table WHERE user_name = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    Session::start();
                    Session::set('logged_in', true);
                    Session::set('user_id', $user['user_id']);
                    Session::set('user_name', $user['user_name']);
                    Session::set('profile_pic', $user['profile_pic']);
                    header("Location: /");
                    exit;
                } else {
                    $error = "Invalid credentials.";
                }
            } else {
                $error = "User not found.";
            }
        } else {
            // Show login form
            require __DIR__ . '/../views/login.php';
            return;
        }
    }

    public function logout() {
        Session::destroy();
        header("Location: /login");
        exit;
    }

    public function updateUser() {
        if (!Session::isLoggedIn()) {
            header("Location: /login");
            exit;
        }
        $user_id = Session::get('user_id');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $new_username = trim($_POST['username']);
            $new_email = trim($_POST['email']);
            $new_contact = trim($_POST['contactnumber']);
            $profile_pic_path = null;

            // Handle profile picture upload
            if (isset($_FILES['pic']) && $_FILES['pic']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = __DIR__ . '/../assets/profilepic/';
                $original_name = $_FILES['pic']['name'];
                $ext = pathinfo($original_name, PATHINFO_EXTENSION);

                // Generate UUID (safe version using uniqid and bin2hex)
                $uuid = bin2hex(random_bytes(16));
                $filename = $uuid . '.' . $ext;
                $target_path = $upload_dir . $filename;
                $web_path = '/assets/profilepic/' . $filename;

                if (move_uploaded_file($_FILES['pic']['tmp_name'], $target_path)) {
                    $profile_pic_path = $web_path;
                } else {
                    $error = "Failed to upload profile picture.";
                }
            }

            // Prepare query based on whether profile picture was uploaded
            if ($profile_pic_path) {
                $stmt = $this->conn->prepare("UPDATE user_table SET user_name = ?, email = ?, contact_number = ?, profile_pic = ? WHERE user_id = ?");
                $stmt->bind_param("ssssi", $new_username, $new_email, $new_contact, $profile_pic_path, $user_id);
            } else {
                $stmt = $this->conn->prepare("UPDATE user_table SET user_name = ?, email = ?, contact_number = ? WHERE user_id = ?");
                $stmt->bind_param("sssi", $new_username, $new_email, $new_contact, $user_id);
            }

            if ($stmt->execute()) {
                Session::set('user_name', $new_username);
                if ($profile_pic_path){
                    Session::set('profile_pic', $profile_pic_path);
                }
                $success = "Profile updated.";
            } else {
                $error = "Update failed: " . $stmt->error;
            }
        }

        // Fetch user info
        $stmt = $this->conn->prepare("SELECT * FROM user_table WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = new UserEntity($result->fetch_assoc());
        // Fetch shipping info for user
        $stmt = $this->conn->prepare("SELECT * FROM shipping_address_table WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $shippingEntities = [];
        while ($row = $result->fetch_assoc()) {
            $shippingEntities[] = new ShippingEntity($row);
        }
        // Fetch card info for user
        $stmt = $this->conn->prepare("SELECT * FROM credit_card_table WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $paymentEntities = [];
        while ($row = $result->fetch_assoc()) {
            $paymentEntities[] = new PaymentEntity($row);
        }
        require __DIR__ . '/../views/userpage.php';
    }

    public function deleteUser() {
        Session::start();

        // Only allow POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo "Method Not Allowed";
            exit;
        }
        $user_id = (int)($_POST['user_id'] ?? 0);
        $input_password = $_POST['password'] ?? '';

        // Ensure user is logged in and matches session
        if (!Session::get('user_id') || $user_id !== Session::get('user_id')) {
            http_response_code(403);
            echo "Unauthorized action.";
            exit;
        }

        // Fetch hashed password from DB
        $stmt = $this->conn->prepare("SELECT password FROM user_table WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows !== 1) {
            http_response_code(404);
            echo "User not found.";
            exit;
        }

        $user = $result->fetch_assoc();
        $hashed_password = $user['password'];

        // Verify password
        if (!password_verify($input_password, $hashed_password)) {
            http_response_code(401);
            echo "Invalid password.";
            exit;
        }

        // Proceed with deletion
        $delete_stmt = $this->conn->prepare("DELETE FROM user_table WHERE user_id = ?");
        $delete_stmt->bind_param("i", $user_id);

        if ($delete_stmt->execute()) {
            Session::destroy();
            header("Location: /login?deleted=1");
            exit;
        } else {
            echo "Failed to delete account: " . $delete_stmt->error;
        }
    }

    public function changePassword() {
        Session::start();

        // Only allow POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo "Method Not Allowed";
            exit;
        }

        $user_id = (int)($_POST['user_id'] ?? 0);
        $current_password = trim($_POST['current_password'] ?? '');
        $new_password = trim($_POST['new_password'] ?? '');
        $confirm_new_password = trim($_POST['confirm_new_password'] ?? '');

        // Ensure user is logged in and matches session
        if (!Session::get('user_id') || $user_id !== Session::get('user_id')) {
            http_response_code(403);
            echo "Unauthorized action.";
            exit;
        }

        // Validate input
        if (empty($current_password) || empty($new_password) || empty($confirm_new_password)) {
            http_response_code(400);
            echo "All fields are required.";
            exit;
        }

        if ($new_password !== $confirm_new_password) {
            http_response_code(400);
            echo "New password and confirmation do not match.";
            exit;
        }

        // Fetch the user's current hashed password
        $stmt = $this->conn->prepare("SELECT password FROM user_table WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows !== 1) {
            http_response_code(404);
            echo "User not found.";
            exit;
        }

        $user = $result->fetch_assoc();
        $hashed_password = $user['password'];

        // Verify the current password
        if (!password_verify($current_password, $hashed_password)) {
            http_response_code(401);
            echo "Current password is incorrect.";
            exit;
        }

        // Hash the new password
        $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update the password in the database
        $update_stmt = $this->conn->prepare("UPDATE user_table SET password = ? WHERE user_id = ?");
        $update_stmt->bind_param("si", $new_hashed_password, $user_id);

        if ($update_stmt->execute()) {
            header("Location: /userpage");
            exit;
        } else {
            $error = "Update failed: " . $stmt->error;
        }
    }

}
<?php
namespace Alimama\Controllers;
use Alimama\Models\DB;
use Alimama\Models\Session;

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

        require __DIR__ . '/../views/register.php';
    }

    public function loginUser() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['user_name']);
            $password = $_POST['password'];

            $stmt = $this->conn->prepare("SELECT user_id, user_name, password FROM user_table WHERE user_name = ?");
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
                    header("Location: /index");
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

        require __DIR__ . '/../views/login.php';
    }

    // public function updateUser() {
    //     session_start();
    //     if (!isset($_SESSION['user_id'])) {
    //         header("Location: /login");
    //         exit;
    //     }

    //     $user_id = $_SESSION['user_id'];

    //     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //         $new_username = trim($_POST['username']);
    //         $new_email = trim($_POST['email']);

    //         $stmt = $this->conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
    //         $stmt->bind_param("ssi", $new_username, $new_email, $user_id);

    //         if ($stmt->execute()) {
    //             $_SESSION['username'] = $new_username;
    //             $success = "Profile updated.";
    //         } else {
    //             $error = "Update failed: " . $stmt->error;
    //         }
    //     }

    //     // Fetch updated info
    //     $stmt = $this->conn->prepare("SELECT username, email FROM users WHERE id = ?");
    //     $stmt->bind_param("i", $user_id);
    //     $stmt->execute();
    //     $result = $stmt->get_result();
    //     $user = $result->fetch_assoc();

    //     require __DIR__ . '/../views/userpage.php';
    // }
}
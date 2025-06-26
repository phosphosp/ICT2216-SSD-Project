<?php
namespace Alimama\Controllers;

use Alimama\Models\DB;
use Alimama\Models\Session;
use Alimama\Models\ProductEntity;

class ProductController {
    public function getMyProducts() {
        Session::start();

        if (!Session::isLoggedIn()) {
            header('Location: /login');
            exit;
        }

        $user_id = $_SESSION['user_id'];

        $conn = DB::getConnection();
        $stmt = $conn->prepare("SELECT * FROM product_table WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }

        $stmt->close();

        // Pass the products to the view
        require __DIR__ . '/../views/products.php';
    }

    public function addProduct() {
        Session::start();

        if (!Session::isLoggedIn()) {
            header('Location: /login');
            exit;
        }

        $user_id = $_SESSION['user_id'];

        // Check if all fields are there
        $requiredFields = ['product_name', 'product_description', 'product_price', 'product_inventory'];
        foreach ($requiredFields as $field) {
            if (empty($_POST[$field])) {
                http_response_code(400);
                echo "Error: Missing required field: $field";
                exit;
            }
        }
        if (!isset($_FILES['product_pic']) || $_FILES['product_pic']['error'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo "Error: Product image is required.";
            exit;
        }
        $user_id = $_SESSION['user_id'];
        $name = trim($_POST['product_name']);
        $desc = trim($_POST['product_description']);
        $price = floatval($_POST['product_price']);
        $inventory = intval($_POST['product_inventory']);

        // Handle file upload
        $pic_path = '';
        if (isset($_FILES['product_pic']) && $_FILES['product_pic']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['product_pic']['name'], PATHINFO_EXTENSION);
            $uuid = bin2hex(random_bytes(16)); // generate a UUID-like string
            $pic_path = "assets/productpic/{$uuid}." . strtolower($ext);
            move_uploaded_file($_FILES['product_pic']['tmp_name'], __DIR__ . '/../' . $pic_path);
        }

        $conn = DB::getConnection();
        $stmt = $conn->prepare("INSERT INTO product_table (user_id, product_name, product_pic, product_description, product_price, product_inventory) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssdi", $user_id, $name, $pic_path, $desc, $price, $inventory);
        $stmt->execute();
        $stmt->close();

        header('Location: /products');
        exit;
    }

    public function getProductDetails() {
        Session::start();

        if (!isset($_GET['product_id']) || !is_numeric($_GET['product_id'])) {
            http_response_code(400);
            echo "Invalid product ID.";
            exit;
        }

        $product_id = intval($_GET['product_id']);
        $conn = DB::getConnection();

        // Fetch product details
        $stmt = $conn->prepare("SELECT p.*, u.user_name 
                                FROM product_table p 
                                JOIN user_table u ON p.user_id = u.user_id 
                                WHERE p.product_id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            http_response_code(404);
            echo "Product not found.";
            exit;
        }
        $product = new \Alimama\Models\ProductEntity($result->fetch_assoc());
        $stmt->close();

        // Fetch reviews for the product
        $stmt = $conn->prepare("SELECT r.*, u.user_name 
                                FROM review_table r 
                                JOIN user_table u ON r.user_id = u.user_id 
                                WHERE r.product_id = ? 
                                ORDER BY r.created_at DESC");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $reviews = [];
        while ($row = $result->fetch_assoc()) {
            $reviews[] = new \Alimama\Models\ReviewEntity($row);
        }
        $stmt->close();

        require __DIR__ . '/../views/productdetails.php';
    }

    public function updateProduct() {
        Session::start();

        if (!Session::isLoggedIn()) {
            http_response_code(401);
            echo "Unauthorized";
            return;
        }

        // Ensure required fields are set
        $required = ['product_id', 'product_name', 'product_price', 'product_description', 'product_inventory'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                http_response_code(400);
                echo "Missing required field: $field";
                return;
            }
        }

        $product_id = (int) $_POST['product_id'];
        $product_name = trim($_POST['product_name']);
        $product_price = (float) $_POST['product_price'];
        $product_description = trim($_POST['product_description']);
        $product_inventory = (int) $_POST['product_inventory'];

        $conn = DB::getConnection();

        // Verify ownership of the product before updating
        $checkStmt = $conn->prepare("SELECT user_id FROM product_table WHERE product_id = ?");
        $checkStmt->bind_param("i", $product_id);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows === 0) {
            http_response_code(404);
            echo "Product not found.";
            return;
        }

        $product = $checkResult->fetch_assoc();
        if ((int) $product['user_id'] !== (int) Session::get('user_id')) {
            http_response_code(403);
            echo "You do not have permission to edit this product.";
            return;
        }

        // Handle image upload (if product_pic is present)
        $pic_path = null;
        if (isset($_FILES['product_pic']) && $_FILES['product_pic']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['product_pic']['name'], PATHINFO_EXTENSION);
            $uuid = bin2hex(random_bytes(16));
            $pic_path = "assets/productpic/$uuid." . strtolower($ext);
            $destination = __DIR__ . '/../' . $pic_path;

            if (!move_uploaded_file($_FILES['product_pic']['tmp_name'], $destination)) {
                http_response_code(500);
                echo "Failed to upload image.";
                return;
            }
        }

        // Build query dynamically based on image presence
        if ($pic_path) {
            $stmt = $conn->prepare("UPDATE product_table SET product_name = ?, product_description = ?, product_price = ?, product_inventory = ?, product_pic = ?, updated_at = NOW() WHERE product_id = ?");
            $stmt->bind_param("ssdisi", $product_name, $product_description, $product_price, $product_inventory, $pic_path, $product_id);
        } else {
            $stmt = $conn->prepare("UPDATE product_table SET product_name = ?, product_description = ?, product_price = ?, product_inventory = ?, updated_at = NOW() WHERE product_id = ?");
            $stmt->bind_param("ssdii", $product_name, $product_description, $product_price, $product_inventory, $product_id);
        }

        if (!$stmt->execute()) {
            http_response_code(500);
            echo "Failed to update product.";
            return;
        }

        http_response_code(200);
        echo "Product updated successfully.";
    }

    public function deleteProduct() {
        Session::start();

        if (!Session::isLoggedIn()) {
            http_response_code(401);
            echo "Unauthorized";
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $product_id = $input['product_id'] ?? null;

        if (!$product_id || !is_numeric($product_id)) {
            http_response_code(400);
            echo "Invalid product ID.";
            return;
        }

        $conn = DB::getConnection();
        $user_id = Session::get('user_id');

        // Validate ownership first
        $checkStmt = $conn->prepare("SELECT user_id FROM product_table WHERE product_id = ?");
        $checkStmt->bind_param("i", $product_id);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows === 0) {
            http_response_code(404);
            echo "Product not found.";
            return;
        }

        $product = $checkResult->fetch_assoc();
        if ((int)$product['user_id'] !== (int)$user_id) {
            http_response_code(403);
            echo "You do not have permission to delete this product.";
            return;
        }

        // Proceed with deletion
        $deleteStmt = $conn->prepare("DELETE FROM product_table WHERE product_id = ?");
        $deleteStmt->bind_param("i", $product_id);
        $deleteStmt->execute();

        if ($deleteStmt->affected_rows > 0) {
            http_response_code(200);
            echo "Product deleted.";
        } else {
            http_response_code(500);
            echo "Failed to delete product.";
        }
    }

}

?>
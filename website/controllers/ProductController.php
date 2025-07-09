<?php
namespace Alimama\Controllers;

use Alimama\Boundary\BaseUI;
use Alimama\Boundary\IndexUI;
use Alimama\Boundary\ProductUI;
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
        ProductUI::viewAllProducts($products);
    }

    public function addProduct() {
        Session::start();

        if (!Session::isLoggedIn()) {
            BaseUI::redirectTo('/login');
        }

        $user_id = $_SESSION['user_id'];

        // Check if all fields are there
        $requiredFields = ['product_name', 'product_description', 'product_price', 'product_inventory'];
        foreach ($requiredFields as $field) {
            if (!isset($_POST[$field])) {
                BaseUI::showBadRequest("Missing required field: $field");
            }
        }
        if (!isset($_FILES['product_pic']) || $_FILES['product_pic']['error'] !== UPLOAD_ERR_OK) {
            BaseUI::showBadRequest("Product image is required.");
        }
        $user_id = $_SESSION['user_id'];
        $name = isset($_POST['product_name']) && is_string($_POST['product_name']) ? trim($_POST['product_name']) : '';
        $desc = isset($_POST['product_description']) && is_string($_POST['product_description']) ? trim($_POST['product_description']) : '';
        $price = isset($_POST['product_price']) && is_numeric($_POST['product_price']) ? (float)$_POST['product_price'] : 0.0;
        $inventory = isset($_POST['product_inventory']) && is_numeric($_POST['product_inventory']) ? (int)$_POST['product_inventory'] : 0;
        $csrf_token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;

        if ($inventory < 0) {
            BaseUI::showBadRequest("Inventory cannot be negative.");
            exit;
        }

        if ($price < 0) {
            BaseUI::showBadRequest("Price cannot be negative.");
            exit;
        }

        // Validate CSRF Token
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            exit;
        }

        // Handle file upload
        $pic_path = '';
        if (isset($_FILES['product_pic']) && $_FILES['product_pic']['error'] === UPLOAD_ERR_OK) {
            // Allowed extensions and MIME types
            $allowed_extensions = ['jpg', 'jpeg', 'png'];
            $allowed_mime_types = ['image/jpeg', 'image/png'];
            // Get and validate extension
            $ext = strtolower(pathinfo($_FILES['product_pic']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed_extensions)) {
                BaseUI::showError("Invalid file extension.");
                exit;
            }
            // Validate MIME type from file content
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['product_pic']['tmp_name']);
            if (!in_array($mime, $allowed_mime_types)) {
                BaseUI::showError("Invalid file extension.");
                exit;
            }
            // Validate actual image content
            if (!getimagesize($_FILES['product_pic']['tmp_name'])) {
                BaseUI::showError("Invalid file extension.");
                exit;
            }
            // Generate UUID-based filename
            $uuid = bin2hex(random_bytes(16));
            $pic_path = "assets/productpic/{$uuid}.$ext";
            $destination = __DIR__ . '/../' . $pic_path;
            // Move file
            if (!move_uploaded_file($_FILES['product_pic']['tmp_name'], $destination)) {
                BaseUI::showError("Failed to upload image.");
                exit;
            }
        }

        $conn = DB::getConnection();
        $stmt = $conn->prepare("INSERT INTO product_table (user_id, product_name, product_pic, product_description, product_price, product_inventory) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssdi", $user_id, $name, $pic_path, $desc, $price, $inventory);
        $stmt->execute();
        $stmt->close();

        BaseUI::redirectTo('/products');
    }

    public function getProductDetails() {
        Session::start();

        $product_id = isset($_GET['product_id']) && is_numeric($_GET['product_id']) ? (int)$_GET['product_id'] : 0;

        if ($product_id <= 0) {
            BaseUI::showBadRequest("Invalid product ID.");
            return;
        }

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
            BaseUI::showError("Product not found.");
        }
        $product = new ProductEntity($result->fetch_assoc());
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
            BaseUI::showUnauthorized();
        }

        // Ensure required fields are set
        $required = ['product_id', 'product_name', 'product_price', 'product_description', 'product_inventory'];
        foreach ($required as $field) {
            if (!isset($_POST[$field])) {
                BaseUI::showBadRequest("Missing required field: $field");
            }
        }

        $product_id = isset($_POST['product_id']) && is_numeric($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        $product_name = isset($_POST['product_name']) && is_string($_POST['product_name']) ? trim($_POST['product_name']) : '';
        $product_description = isset($_POST['product_description']) && is_string($_POST['product_description']) ? trim($_POST['product_description']) : '';
        $product_price = isset($_POST['product_price']) && is_numeric($_POST['product_price']) ? (float)$_POST['product_price'] : 0.0;
        $product_inventory = isset($_POST['product_inventory']) && is_numeric($_POST['product_inventory']) ? (int)$_POST['product_inventory'] : 0;
        $csrf_token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;

        if ($product_inventory < 0) {
            BaseUI::showBadRequest("Inventory cannot be negative.");
            exit;
        }

        // Validate CSRF Token
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            exit;
        }

        $conn = DB::getConnection();

        // Verify ownership of the product before updating
        $checkStmt = $conn->prepare("SELECT user_id FROM product_table WHERE product_id = ?");
        $checkStmt->bind_param("i", $product_id);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows === 0) {
            BaseUI::showError("Product not found.");
        }

        $product = $checkResult->fetch_assoc();
        if ((int) $product['user_id'] !== (int) Session::get('user_id')) {
            BaseUI::showError("You do not have permission to edit this product.", 403);
        }

        // Handle image upload (if product_pic is present)
        $pic_path = null;
        if (isset($_FILES['product_pic']) && $_FILES['product_pic']['error'] === UPLOAD_ERR_OK) {
            $allowed_extensions = ['jpg', 'jpeg', 'png'];
            $allowed_mime_types = ['image/jpeg', 'image/png'];
            $ext = strtolower(pathinfo($_FILES['product_pic']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed_extensions)) {
                BaseUI::showError("Invalid file extension.");
                exit;
            }

            // Validate MIME type
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['product_pic']['tmp_name']);
            if (!in_array($mime, $allowed_mime_types)) {
                BaseUI::showError("Invalid file extension.");
                exit;
            }

            // Check real image content
            if (!getimagesize($_FILES['product_pic']['tmp_name'])) {
                BaseUI::showError("Invalid file extension.");
                exit;
            }

            // Generate random filename and build path
            $uuid = bin2hex(random_bytes(16));
            $pic_path = "assets/productpic/$uuid.$ext";
            $destination = __DIR__ . '/../' . $pic_path;

            if (!move_uploaded_file($_FILES['product_pic']['tmp_name'], $destination)) {
                BaseUI::showError("Failed to upload image.");
                exit;
            }

            // Optional: set file permissions
            chmod($destination, 0644);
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
            BaseUI::showError("Failed to update product.");
        }

        BaseUI::showSuccess("Product updated successfully.");
    }

    public function deleteProduct() {
        Session::start();

        if (!Session::isLoggedIn()) {
            BaseUI::showUnauthorized();
        }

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

        $product_id = $data['product_id'] ?? null;
        $csrf_token = isset($data['csrf_token']) && is_string($data['csrf_token']) ? $data['csrf_token'] : null;

        // Validate CSRF Token
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            exit;
        }

        if (!$product_id || !is_numeric($product_id)) {
            BaseUI::showBadRequest("Invalid product ID.");
        }

        $conn = DB::getConnection();
        $user_id = Session::get('user_id');

        // Validate ownership first
        $checkStmt = $conn->prepare("SELECT user_id FROM product_table WHERE product_id = ?");
        $checkStmt->bind_param("i", $product_id);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows === 0) {
            BaseUI::showBadRequest("Product not found.");
        }

        $product = $checkResult->fetch_assoc();
        if ((int)$product['user_id'] !== (int)$user_id) {
            BaseUI::showError("You do not have permission to delete this product.", 403);
        }

        // Proceed with deletion
        $deleteStmt = $conn->prepare("DELETE FROM product_table WHERE product_id = ?");
        $deleteStmt->bind_param("i", $product_id);
        $deleteStmt->execute();

        if ($deleteStmt->affected_rows > 0) {
            BaseUI::showSuccess("Product deleted successfully.");
        } else {
            BaseUI::showError("Failed to delete product.");
        }
    }

    public function searchProducts() {
        Session::start();

        $search_query = isset($_GET['search_query']) && is_string($_GET['search_query']) ? trim($_GET['search_query']) : '';
        
        if (empty($search_query)) {
            // If no search query, show all products
            $conn = DB::getConnection();
            $stmt = $conn->prepare("SELECT p.*, u.user_name 
                                FROM product_table p 
                                JOIN user_table u ON p.user_id = u.user_id 
                                ORDER BY p.created_at DESC");
            $stmt->execute();
        } else {
            // Search in product name and description
            $conn = DB::getConnection();
            $search_param = "%{$search_query}%";
            $stmt = $conn->prepare("SELECT p.*, u.user_name 
                                FROM product_table p 
                                JOIN user_table u ON p.user_id = u.user_id 
                                WHERE p.product_name LIKE ? OR p.product_description LIKE ? 
                                ORDER BY p.created_at DESC");
            $stmt->bind_param("ss", $search_param, $search_param);
            $stmt->execute();
        }
        
        $result = $stmt->get_result();
        
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        $stmt->close();
        
        // Pass the search query and products to the view
        require __DIR__ . '/../views/search_results.php';
    }

    //Get main page products (For main page)
    public function getMainPageProducts() {
        $conn = DB::getConnection();
        //Get All Prods
        $stmt = $conn->prepare("
                                SELECT 
                                p.product_id, p.product_name, p.product_pic, p.product_description, p.product_price, p.product_inventory, p.created_at, p.updated_at, u.user_name 
                                FROM ict2216db.product_table p JOIN ict2216db.user_table u ON p.user_id = u.user_id;
                            ");
        $stmt->execute();
        $result = $stmt->get_result();

        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }

        //Get Newest Prods
        $stmt = $conn->prepare("
                                SELECT 
                                p.product_id, p.product_name, p.product_pic, p.product_description, p.product_price, p.product_inventory, p.created_at, p.updated_at, u.user_name 
                                FROM ict2216db.product_table p JOIN ict2216db.user_table u ON p.user_id = u.user_id
                                ORDER BY p.created_at DESC;
                            ");
        $stmt->execute();
        $result = $stmt->get_result();

        $productsNew = [];
        while ($row = $result->fetch_assoc()) {
            $productsNew[] = $row;
        }

        $stmt->close();

        // Pass the products to the view
        IndexUI::viewProducts($products, $productsNew);
    }
}

?>
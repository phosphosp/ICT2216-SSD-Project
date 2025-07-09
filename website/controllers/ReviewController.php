<?php
namespace Alimama\Controllers;

use Alimama\Models\DB;
use Alimama\Models\Session;
use Alimama\Models\ReviewEntity;
use Alimama\Boundary\BaseUI;

class ReviewController {
    // Get reviews for a specific product
    public function getReviewsForProduct() {
        Session::start();

        if (!isset($_GET['product_id']) || !is_numeric($_GET['product_id'])) {
            http_response_code(400);
            echo "Invalid product ID.";
            exit;
        }

        $product_id = intval($_GET['product_id']);
        $conn = DB::getConnection();

        $stmt = $conn->prepare("
            SELECT r.*, u.user_name 
            FROM review_table r
            JOIN user_table u ON r.user_id = u.user_id
            WHERE r.product_id = ?
            ORDER BY r.created_at DESC
        ");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $reviews = [];
        while ($row = $result->fetch_assoc()) {
            $reviews[] = new ReviewEntity($row);
        }

        $stmt->close();

        // Pass reviews to the view
        require __DIR__ . '/../views/productdetails.php';
    }

    // Add a new review
    public function addReview() {
        Session::start();

        if (!Session::isLoggedIn()) {
            header('Location: /login');
            exit;
        }

        $requiredFields = ['product_id', 'review'];
        foreach ($requiredFields as $field) {
            if (empty($_POST[$field])) {
                http_response_code(400);
                echo "Error: Missing required field: $field";
                exit;
            }
        }

        $product_id = isset($_POST['product_id']) && is_numeric($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        $review_content = isset($_POST['review']) && is_string($_POST['review']) ? trim((string)$_POST['review']) : '';

        if ($product_id <= 0 || $review_content === '') {
            http_response_code(400);
            echo "Invalid input";
            exit;
        }

        $user_id = Session::get('user_id');
        $csrf_token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;

        // Validate CSRF Token
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            exit;
        }

        $conn = DB::getConnection();

        // Ownership check: prevent reviewing your own product
        $stmt = $conn->prepare("SELECT user_id FROM product_table WHERE product_id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $owner_id = null;
        $stmt->bind_result($owner_id);
        if ($stmt->fetch() && (int)$owner_id === (int)$user_id) {
            http_response_code(403);
            echo "You cannot review your own product.";
            exit;
        }
        $stmt->close();

        // Insert review
        $stmt = $conn->prepare("INSERT INTO review_table (user_id, product_id, review, created_at, updated_at) 
                                VALUES (?, ?, ?, NOW(), NOW())");
        $stmt->bind_param("iis", $user_id, $product_id, $review_content);

        if (!$stmt->execute()) {
            http_response_code(500);
            echo "Failed to add review.";
            exit;
        }

        $stmt->close();

        header("Location: /product-details?product_id=$product_id");
        exit;
    }


    // Edit an existing review
    public function editReview() {
        Session::start();

        if (!Session::isLoggedIn()) {
            http_response_code(401);
            echo "Unauthorized";
            exit;
        }

        $requiredFields = ['review_id', 'review', 'csrf_token'];
        foreach ($requiredFields as $field) {
            if (empty($_POST[$field])) {
                http_response_code(400);
                echo "Error: Missing required field: $field";
                exit;
            }
        }

        $product_id = isset($_POST['product_id']) && is_numeric($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        $review_id = isset($_POST['review_id']) && is_string($_POST['review_id']) ? (int)$_POST['review_id'] : 0;
        $review_content = isset($_POST['review']) && is_string($_POST['review']) ? trim((string)$_POST['review']) : '';

        if ($review_id <= 0 || $product_id <= 0 || $review_content === '') {
            http_response_code(400);
            echo "Invalid input.";
            exit;
        }

        $user_id = Session::get('user_id');
        $csrf_token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
        // Validate CSRF Token
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            exit;
        }

        $conn = DB::getConnection();

        // Ensure the user owns the review
        $stmt = $conn->prepare("SELECT user_id FROM review_table WHERE review_id = ?");
        $stmt->bind_param("i", $review_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            http_response_code(404);
            echo "Review not found.";
            exit;
        }

        $review = $result->fetch_assoc();
        if ((int) $review['user_id'] !== (int) $user_id) {
            http_response_code(403);
            echo "You do not have permission to edit this review.";
            exit;
        }

        $stmt = $conn->prepare("UPDATE review_table SET review = ?, updated_at = NOW() WHERE review_id = ?");
        $stmt->bind_param("si", $review_content, $review_id);

        if (!$stmt->execute()) {
            http_response_code(500);
            echo "Failed to update review.";
            exit;
        }

        $stmt->close();

        header("Location: /product-details?product_id=$product_id");
        exit;
    }

    // Delete a review
    public function deleteReview() {
        Session::start();

        if (!Session::isLoggedIn()) {
            http_response_code(401);
            echo "Unauthorized";
            exit;
        }

        $review_id = isset($_POST['review_id']) && is_numeric($_POST['review_id']) ? (int)$_POST['review_id'] : 0;
        $product_id = isset($_POST['product_id']) && is_numeric($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

        if ($review_id <= 0 || $product_id <= 0) {
            http_response_code(400);
            echo "Invalid review ID or product ID.";
            exit;
        }

        $csrf_token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
        // Validate CSRF Token
        if (!Session::validateCsrfToken($csrf_token)) {
            BaseUI::showError("Invalid CSRF token.");
            exit;
        }

        $conn = DB::getConnection();
        $user_id = Session::get('user_id');

        // Ensure the user owns the review
        $stmt = $conn->prepare("SELECT user_id FROM review_table WHERE review_id = ?");
        $stmt->bind_param("i", $review_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            http_response_code(404);
            echo "Review not found.";
            exit;
        }

        $review = $result->fetch_assoc();
        if ((int) $review['user_id'] !== (int) $user_id) {
            http_response_code(403);
            echo "You do not have permission to delete this review.";
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM review_table WHERE review_id = ?");
        $stmt->bind_param("i", $review_id);

        if (!$stmt->execute()) {
            http_response_code(500);
            echo "Failed to delete review.";
            exit;
        }

        // Redirect back to the product details page
        header("Location: /product-details?product_id=$product_id");
        exit;
    }
}

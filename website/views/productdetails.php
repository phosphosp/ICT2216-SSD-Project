<?php
use Alimama\Models\DB;
use Alimama\Models\Session;

/** @psalm-suppress UnnecessaryVarAnnotation */
/** @var \Alimama\Models\ProductEntity $product */
/** @var \Alimama\Models\ReviewEntity[] $reviews */

Session::start();
?>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="assets/css/alimama.css">
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <title>Alimama</title>
    <script>
        function submitEditProduct(event) {
            event.preventDefault();
            const formData = new FormData();
            
            // Append fields
            formData.append('product_id', document.getElementById('edit_product_id').value);
            formData.append('product_name', document.getElementById('edit_product_name').value);
            formData.append('product_price', document.getElementById('edit_product_price').value);
            formData.append('product_description', document.getElementById('edit_product_description').value);
            formData.append('product_inventory', document.getElementById('edit_product_inventory').value);
            formData.append('csrf_token', document.getElementById('csrf_token').value);
            
            // Append file (only if selected)
            const fileInput = document.getElementById('edit_product_pic');
            if (fileInput.files.length > 0) {
                formData.append('product_pic', fileInput.files[0]);
            }

            fetch('/product-details', {
                method: 'POST',
                body: formData
            }).then(res => {
                if (res.ok) {
                    location.reload();
                } else {
                    res.text().then(text => alert('Failed: ' + text));
                }
            }).catch(err => {
                alert('Upload failed: ' + err.message);
            });
        }

        function submitDeleteProduct(event) {
            event.preventDefault();

            const id = document.getElementById('delete_product_id').value;
            const csrf_token = document.getElementById('csrf_token').value;

            fetch('/product-details', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ product_id: id, csrf_token: csrf_token })
            }).then(res => {
                if (res.ok) {
                    window.location.href = '/products';
                } else {
                    res.text().then(text => alert('Failed to delete product: ' + text));
                }
            }).catch(err => {
                alert('Delete failed: ' + err.message);
            });
        }
    </script>
</head>

<body>
    <?php include __DIR__ . '/components/navbar.php'; ?>
    <div class="container mt-4">
        <div class="row">
            <!-- Product Image -->
            <div class="col-md-5 text-center mb-3">
                <img src="<?= htmlspecialchars($product->getProductPic()) ?>" class="img-fluid rounded" alt="Product Image" style="max-height: 300px;">
            </div>

            <!-- Product Info -->
            <div class="col-md-7">
                <h1 class="mb-2"><?= htmlspecialchars($product->getProductName()) ?></h1>
                <h3 class="text-success mb-3">SGD$<?= number_format($product->getProductPrice(), 2) ?></h3>
                <p class="text-muted">Uploaded by <strong><?= htmlspecialchars($product->getUsername()) ?></strong></p>
                <?php if ($product->getProductInventory() == 0): ?>
                    <p class="text-danger"><strong>Out of Stock!</strong></p>
                <?php else: ?>
                    <p class="text-muted">Only <strong><?= htmlspecialchars((string)$product->getProductInventory()) ?></strong> left!</p>
                <?php endif; ?>
                <p><?= nl2br(htmlspecialchars($product->getProductDescription())) ?></p>

                <!-- Buttons -->
                <div class="row row-cols-auto g-2 mt-4">
                    <?php if (Session::get('user_name') === $product->getUsername()): ?>
                        <div class="col">
                            <button class="btn btn-danger w-100" style="min-width: 140px;" data-bs-toggle="modal" data-bs-target="#deleteProductModal">Delete Item</button>
                        </div>
                        <div class="col">
                            <button class="btn btn-primary w-100" style="min-width: 140px;" data-bs-toggle="modal" data-bs-target="#editProductModal">Edit Item</button>
                        </div>
                    <?php endif; ?>

                    <?php if (Session::isLoggedIn()): ?>
                        <div class="col">
                            <form action="/cart" method="post">
                                <input type="hidden" name="product_id" value="<?= $product->getProductId() ?>">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
                                <button class="btn btn-info w-100" style="min-width: 140px;">
                                    <i class="fas fa-cart-plus"></i> Add to cart
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5" style="padding-bottom: 100px;">
    <h2 class="mb-4 text-center">User Reviews</h2>

    <!-- Review Form -->
    <?php if (Session::isLoggedIn() && $product->getUserId() !== Session::get('user_id')): ?>
        <form method="POST" action="/reviews/add" class="mb-4">
            <input type="hidden" name="product_id" value="<?= htmlspecialchars((string)$product->getProductId()) ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
            <div class="mb-3">
                <textarea name="review" class="form-control" placeholder="Enter your review..." rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-info">Submit Review</button>
        </form>
    <?php endif; ?>

    <!-- Reviews List -->
    <?php if (!empty($reviews)): ?>
        <?php foreach ($reviews as $review): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <p class="card-text"><?= htmlspecialchars($review->getReview()) ?></p>
                    <p class="card-text text-muted">
                        By <strong><?= htmlspecialchars($review->getUsername()) ?></strong>
                        on <?= htmlspecialchars(($timestamp = strtotime($review->getCreatedAt())) !== false ? date("F j, Y, g:i a", $timestamp) : 'Unknown date') ?>
                    </p>

                    <?php if (Session::get('user_id') === $review->getUserId()): ?>
                        <div class="d-flex gap-2 align-items-center">
                            <!-- Delete Form -->
                            <form method="POST" action="/reviews/delete" class="m-0 p-0" onsubmit="return confirm('Are you sure you want to delete this review?');">
                                <input type="hidden" name="review_id" value="<?= $review->getReviewId() ?>">
                                <input type="hidden" name="product_id" value="<?= htmlspecialchars((string)$product->getProductId()) ?>">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>

                            <!-- Edit Button trigger modal -->
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editReviewModal<?= $review->getReviewId() ?>">
                                Edit
                            </button>
                        </div>

                        <!-- Edit Review Modal -->
                        <div class="modal fade" id="editReviewModal<?= $review->getReviewId() ?>" tabindex="-1" aria-labelledby="editReviewModalLabel<?= $review->getReviewId() ?>" aria-hidden="true">
                            <div class="modal-dialog">
                                <form method="POST" action="/reviews/edit">
                                    <input type="hidden" name="review_id" value="<?= $review->getReviewId() ?>">
                                    <input type="hidden" name="product_id" value="<?= $review->getProductId() ?>">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editReviewModalLabel<?= $review->getReviewId() ?>">Edit Review</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <textarea name="review" class="form-control" rows="4" required><?= htmlspecialchars($review->getReview()) ?></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-muted">No reviews yet. Be the first to leave one!</p>
    <?php endif; ?>
    </div>

    
    <!-- Edit Product Modal -->
    <div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form onsubmit="submitEditProduct(event)">
            <input type="hidden" id="edit_product_id" value="<?= $product->getProductId() ?>">

            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body row g-3">
                <div class="col-md-12">
                    <label class="form-label">Product Name</label>
                    <input type="text" id="edit_product_name" class="form-control" value="<?= htmlspecialchars($product->getProductName()) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Price (SGD)</label>
                    <input type="number" id="edit_product_price" class="form-control" step="0.01" value="<?= $product->getProductPrice() ?>" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea id="edit_product_description" class="form-control" rows="3" required><?= htmlspecialchars($product->getProductDescription()) ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Inventory</label>
                    <input type="number" id="edit_product_inventory" class="form-control" value="<?= $product->getProductInventory() ?>" required min="0">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Replace Product Image</label>
                    <input type="file" id="edit_product_pic" accept="image/*" class="form-control">
                </div>
                <input type="hidden" name="csrf_token" id="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
                </div>

                <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
            </form>
        </div>
    </div>
    <!-- Delete Product Modal -->
    <div class="modal fade" id="deleteProductModal" tabindex="-1" aria-labelledby="deleteProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form onsubmit="submitDeleteProduct(event)">
            <input type="hidden" id="delete_product_id" value="<?= $product->getProductId() ?>">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteProductModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                Are you sure you want to delete <strong><?= htmlspecialchars($product->getProductName()) ?></strong>?
                </div>
                <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </div>
            </div>
            </form>
        </div>
    </div>

  <?php include __DIR__ . '/components/footer.php'; ?>
</body>

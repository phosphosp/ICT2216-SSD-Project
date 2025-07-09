<?php
use Alimama\Models\DB;
use Alimama\Models\Session;

Session::start(); // start session
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="assets/css/alimama.css">
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <title>Alimama</title>
</head>
<body>
<?php include __DIR__ . '/components/navbar.php'; ?>
<div class="container mt-4">
    <?php if (Session::isLoggedIn()): ?>
    <div class="d-flex justify-content-between align-items-center">
        <h2>🛒 My Products</h2>
        <button class="btn btn-secondary btn-lg" data-bs-toggle="modal" data-bs-target="#addProductModal">Add Item</button>
    </div>
    <?php endif; ?>

    <div class="row g-4 mt-2" style="padding-bottom: 100px;">
        <?php if (empty($products)): ?>
            <div class="col-12">
                <div class="alert alert-warning text-center" role="alert">
                    🚫 There are no items created by you, start adding now!
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <div class="col-lg-4">
                <div class="card h-100">
                    <form method="GET" action="product-details" class="h-100">
                    <button type="submit" class="w-100 h-100 border-0 bg-white p-0 text-start">
                        <div style="height: 200px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                        <img src="<?= htmlspecialchars($product['product_pic'] ?? 'sample.png') ?>"
                            alt="Product Image"
                            style="max-height: 100%; max-width: 100%; object-fit: contain;">
                        </div>
                        <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($product['product_name']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars($product['product_description']) ?></p>
                        <p class="card-text text-muted">Price: $<?= number_format($product['product_price'], 2) ?></p>
                        <p class="card-text text-muted">Inventory: <?= htmlspecialchars($product['product_inventory']) ?></p>
                        <p class="card-text text-muted">By <?= Session::get('user_name') ?? 'you' ?></p>
                        <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                        </div>
                    </button>
                    </form>
                </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form method="post" action="/products" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="product_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price</label>
                            <div class="input-group">
                                <span class="input-group-text">SGD$</span>
                                <input type="number" name="product_price" class="form-control" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea name="product_description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Inventory</label>
                            <input type="number" name="product_inventory" class="form-control" required min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Product Image</label>
                            <input type="file" name="product_pic" accept="image/*" class="form-control" required>
                        </div>
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </div>
            </form>
        </div>
    </div>

</div>
<?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>

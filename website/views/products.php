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
<div class="page-wrapper">
    <div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center">
        <h2>🛒 My Products</h2>
        <a href="add_itemform.php" class="btn btn-secondary btn-lg">Add Item</a>
    </div>

    <div class="row g-4 mt-2">

        <div class="col-lg-4">
        <div class="card h-100">
            <form method="post" action="product_details.php" class="h-100">
            <button type="submit" class="w-100 h-100 border-0 bg-white p-0 text-start">
                <div style="height: 200px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                <img src="assets/productpic/sample.png"
                    alt="Product Image"
                    style="max-height: 100%; max-width: 100%; object-fit: contain;">
                </div>
                <div class="card-body">
                <h5 class="card-title">Sample Product 1</h5>
                <p class="card-text">Short product description goes here.</p>
                <p class="card-text text-muted">Price: $99.99</p>
                <p class="card-text text-muted">By seller123</p>
                <input type="hidden" name="productid" value="1">
                </div>
            </button>
            </form>
        </div>
        </div>

        <div class="col-lg-4">
        <div class="card h-100">
            <form method="post" action="product_details.php" class="h-100">
            <button type="submit" class="w-100 h-100 border-0 bg-white p-0 text-start">
                <div style="height: 200px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                <img src="assets/productpic/sample.png"
                    alt="Product Image"
                    style="max-height: 100%; max-width: 100%; object-fit: contain;">
                </div>
                <div class="card-body">
                <h5 class="card-title">Sample Product 2</h5>
                <p class="card-text">Another short description here.</p>
                <p class="card-text text-muted">Price: $49.50</p>
                <p class="card-text text-muted">By seller456</p>
                <input type="hidden" name="productid" value="2">
                </div>
            </button>
            </form>
        </div>
        </div>
    </div>
    </div>
</div>
<?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>

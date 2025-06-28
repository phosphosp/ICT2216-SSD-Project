<?php
use Alimama\Models\DB;
use Alimama\Models\Session;
Session::start();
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

<!-- Trending Products -->
<div class="container mt-4">
  <h2>🔥 Trending Products</h2>
  <div class="row g-4 mt-2"> 
    <?php if (empty($products)): ?>
        <div class="col-12">
            <div class="alert alert-warning text-center" role="alert">
                🚫 There are no items listed.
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
                    <p class="card-text text-muted">By <?= htmlspecialchars($product['user_name']) ?></p>
                    <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                    </div>
                </button>
                </form>
            </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- New Products -->
<div class="container mt-5">
  <h2>🆕 New Products</h2>
  <div class="row g-4 mt-2">
    <?php if (empty($productsNew)): ?>
        <div class="col-12">
            <div class="alert alert-warning text-center" role="alert">
                🚫 There are no items listed.
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($productsNew as $product): ?>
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
                    <p class="card-text text-muted">By <?= htmlspecialchars($product['user_name']) ?></p>
                    <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                    </div>
                </button>
                </form>
            </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- Popular Products -->
<div class="container mt-5 mb-5" style="padding-bottom: 100px;">
  <h2>⭐ Popular Products</h2>
  <div class="row g-4 mt-2">
    <?php if (empty($products)): ?>
        <div class="col-12">
            <div class="alert alert-warning text-center" role="alert">
                🚫 There are no items listed.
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
                    <p class="card-text text-muted">By <?= htmlspecialchars($product['user_name']) ?></p>
                    <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                    </div>
                </button>
                </form>
            </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>
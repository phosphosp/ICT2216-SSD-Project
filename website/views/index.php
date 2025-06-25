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
    <?php for ($i = 1; $i <= 6; $i++): ?>
      <div class="col-lg-4">
        <div class="card h-100">
          <form method="post" action="product_details.php" class="h-100">
            <button type="submit" class="w-100 h-100 border-0 bg-white p-0 text-start">

              <!-- Image Container -->
              <div style="height: 200px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                <img src="assets/productpic/sample.png"
                     alt="Product Image"
                     style="max-height: 100%; max-width: 100%; object-fit: contain;">
              </div>

              <!-- Info -->
              <div class="card-body">
                <h5 class="card-title">Trending Product <?= $i ?></h5>
                <p class="card-text">This is a short product description.</p>
                <p class="card-text text-muted">Price: $<?= 50 + $i ?>.00</p>
                <p class="card-text text-muted">By seller<?= $i ?></p>
                <input type="hidden" name="productid" value="<?= $i ?>">
              </div>

            </button>
          </form>
        </div>
      </div>
    <?php endfor; ?>
  </div>
</div>

<!-- New Products -->
<div class="container mt-5">
  <h2>🆕 New Products</h2>
  <div class="row g-4 mt-2">
    <?php for ($i = 1; $i <= 6; $i++): ?>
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
                <h5 class="card-title">New Product <?= $i ?></h5>
                <p class="card-text">Freshly listed product.</p>
                <p class="card-text text-muted">Price: $<?= 60 + $i ?>.00</p>
                <p class="card-text text-muted">By seller<?= $i ?></p>
                <input type="hidden" name="productid" value="<?= $i ?>">
              </div>

            </button>
          </form>
        </div>
      </div>
    <?php endfor; ?>
  </div>
</div>

<!-- Popular Products -->
<div class="container mt-5 mb-5" style="padding-bottom: 100px;">
  <h2>⭐ Popular Products</h2>
  <div class="row g-4 mt-2">
    <?php for ($i = 1; $i <= 6; $i++): ?>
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
                <h5 class="card-title">Popular Product <?= $i ?></h5>
                <p class="card-text">Top rated by customers.</p>
                <p class="card-text text-muted">Price: $<?= 70 + $i ?>.00</p>
                <p class="card-text text-muted">By seller<?= $i ?></p>
                <input type="hidden" name="productid" value="<?= $i ?>">
              </div>

            </button>
          </form>
        </div>
      </div>
    <?php endfor; ?>
  </div>
</div>

<?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>

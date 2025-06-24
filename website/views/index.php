<?php
use Alimama\Models\DB;
use Alimama\Models\Session;

Session::start(); # start session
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
<div class="row" style="margin-top: 1%; height: 25%; margin-left: 10%; margin-right: 10%; width: auto;">
  <div class="card col-lg-4" style="margin: 0%">
    <form name="myform" method="post" action="product_details.php">
      <button type="submit" style="background-color: white; border: 0; padding: 0; width: 100%; height: 100%;">
        <img style="max-height: 200px" src="assets/productpic/sample.png" class="card-img-top" alt="Product Image">
        <div class="card-body">
          <h5 class="card-title">Sample Product 1</h5>
          <p class="card-text">This is a short product description.</p>
          <p class="card-text" style="color: grey;">Price: $99.99</p>
          <p class="card-text" style="color: grey;">By sampleuser</p>
          <input type="hidden" id="productid" name="productid" value="1">
        </div>
      </button>
    </form>
  </div>
  <div class="card col-lg-4" style="margin: 0%">
    <form name="myform" method="post" action="product_details.php">
      <button type="submit" style="background-color: white; border: 0; padding: 0; width: 100%; height: 100%;">
        <img style="max-height: 200px" src="assets/productpic/sample.png" class="card-img-top" alt="Product Image">
        <div class="card-body">
          <h5 class="card-title">Sample Product 2</h5>
          <p class="card-text">This is a short product description.</p>
          <p class="card-text" style="color: grey;">Price: $99.99</p>
          <p class="card-text" style="color: grey;">By sampleuser</p>
          <input type="hidden" id="productid" name="productid" value="1">
        </div>
      </button>
    </form>
  </div>
  <div class="card col-lg-4" style="margin: 0%">
    <form name="myform" method="post" action="product_details.php">
      <button type="submit" style="background-color: white; border: 0; padding: 0; width: 100%; height: 100%;">
        <img style="max-height: 200px" src="assets/productpic/sample.png" class="card-img-top" alt="Product Image">
        <div class="card-body">
          <h5 class="card-title">Sample Product 3</h5>
          <p class="card-text">This is a short product description.</p>
          <p class="card-text" style="color: grey;">Price: $99.99</p>
          <p class="card-text" style="color: grey;">By sampleuser</p>
          <input type="hidden" id="productid" name="productid" value="1">
        </div>
      </button>
    </form>
  </div>
  <div class="card col-lg-4" style="margin: 0%">
    <form name="myform" method="post" action="product_details.php">
      <button type="submit" style="background-color: white; border: 0; padding: 0; width: 100%; height: 100%;">
        <img style="max-height: 200px" src="assets/productpic/sample.png" class="card-img-top" alt="Product Image">
        <div class="card-body">
          <h5 class="card-title">Sample Product 4</h5>
          <p class="card-text">This is a short product description.</p>
          <p class="card-text" style="color: grey;">Price: $99.99</p>
          <p class="card-text" style="color: grey;">By sampleuser</p>
          <input type="hidden" id="productid" name="productid" value="1">
        </div>
      </button>
    </form>
  </div>
  <div class="card col-lg-4" style="margin: 0%">
    <form name="myform" method="post" action="product_details.php">
      <button type="submit" style="background-color: white; border: 0; padding: 0; width: 100%; height: 100%;">
        <img style="max-height: 200px" src="assets/productpic/sample.png" class="card-img-top" alt="Product Image">
        <div class="card-body">
          <h5 class="card-title">Sample Product 5</h5>
          <p class="card-text">This is a short product description.</p>
          <p class="card-text" style="color: grey;">Price: $99.99</p>
          <p class="card-text" style="color: grey;">By sampleuser</p>
          <input type="hidden" id="productid" name="productid" value="1">
        </div>
      </button>
    </form>
  </div>
  <div class="card col-lg-4" style="margin: 0%">
    <form name="myform" method="post" action="product_details.php">
      <button type="submit" style="background-color: white; border: 0; padding: 0; width: 100%; height: 100%;">
        <img style="max-height: 200px" src="assets/productpic/sample.png" class="card-img-top" alt="Product Image">
        <div class="card-body">
          <h5 class="card-title">Sample Product 6</h5>
          <p class="card-text">This is a short product description.</p>
          <p class="card-text" style="color: grey;">Price: $99.99</p>
          <p class="card-text" style="color: grey;">By sampleuser</p>
          <input type="hidden" id="productid" name="productid" value="1">
        </div>
      </button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>

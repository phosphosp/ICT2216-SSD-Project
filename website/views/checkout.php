<?php
use Alimama\Models\Session;
Session::start();
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" type="text/css" href="/assets/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="/assets/css/alimama.css">
  <script src="/assets/js/bootstrap.bundle.min.js"></script>
  <title>Alimama - Checkout</title>
</head>
<body>
<?php include __DIR__ . '/components/navbar.php'; ?>
<div class="container mt-4">
    <h2>Checkout Confirmation</h2>
    <div class="alert alert-success" role="alert">
        Your order has been placed successfully! Thank you for your purchase.
    </div>
    <p>You can view your orders <a href="/orders">here</a>.</p>
</div>
<?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>
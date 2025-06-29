<?php
use Alimama\Models\Session;
Session::start();
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="assets/css/alimama.css">
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <title>Alimama - My Orders</title>
</head>
<body>
<?php include __DIR__ . '/components/navbar.php'; ?>
<div class="container mt-4">
    <h2>🛍️ My Orders</h2>

    <?php if (empty($orders)): /* */?>
        <div class="alert alert-info text-center mt-4" role="alert">
            No orders found. Start shopping now!
        </div>
    <?php else: /* */?>
        <div class="list-group mt-4">
            <?php foreach ($orders as $order): /* */?>
                <a href="/order-details?order_id=<?= htmlspecialchars($order->getOrderId()) ?>" class="list-group-item list-group-item-action">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1">Order #<?= htmlspecialchars($order->getOrderId()) /* */?></h5>
                        <small class="text-muted"><?= htmlspecialchars($order->getOrderDate()) /* */?></small>
                    </div>
                    <p class="mb-1">Total: $<?= number_format($order->getTotalAmount(), 2) /* */?></p>
                    <small>Status: <?= htmlspecialchars($order->getStatus()) /* */?></small>
                </a>
            <?php endforeach; /* */?>
        </div>
    <?php endif; /* */?>
</div>
<?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>
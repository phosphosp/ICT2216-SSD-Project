<?php
use Alimama\Models\Session;
Session::start();
// $order and $orderItems would be passed from the controller
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="assets/css/alimama.css">
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <title>Alimama - Order Details</title>
</head>
<body>
<?php include __DIR__ . '/components/navbar.php'; ?>
<div class="container mt-4">
    <?php if (isset($order) && $order): /* */?>
        <h2>Order #<?= htmlspecialchars($order->getOrderId()) /* */?> Details</h2>
        <div class="card mt-3">
            <div class="card-header">
                Order Information
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Order Date:</strong> <?= htmlspecialchars($order->getOrderDate()) /* */?></li>
                <li class="list-group-item"><strong>Total Amount:</strong> $<?= number_format($order->getTotalAmount(), 2) /* */?></li>
                <li class="list-group-item"><strong>Status:</strong> <?= htmlspecialchars($order->getStatus()) /* */?></li>
                <li class="list-group-item"><strong>Placed By:</strong> <?= htmlspecialchars($order->getUserName()) /* */?></li>
                <?php if (isset($shippingAddress)): ?>
                    <li class="list-group-item">
                        <strong>Shipping Address:</strong><br>
                        <?= htmlspecialchars($shippingAddress->getAddressName()) ?><br>
                        <?= htmlspecialchars($shippingAddress->getAddress()) ?><br>
                        <?= htmlspecialchars($shippingAddress->getUnitNumber()) ?>, <?= htmlspecialchars($shippingAddress->getPostalCode()) ?>
                    </li>
                <?php endif; ?>
                <?php if (isset($cardLast4)): ?>
                    <li class="list-group-item">
                        <strong>Payment Method:</strong><br>
                        **** **** **** <?= htmlspecialchars($cardLast4) ?>
                    </li>
                <?php endif; ?>
            </ul>
        </div>

        <h3 class="mt-4">Items in Order</h3>
        <?php if (!empty($orderItems)): /* */?>
            <table class="table table-bordered table-striped mt-3">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Price at Purchase</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orderItems as $item): /* */?>
                        <tr>
                            <td><a href="/product-details?product_id=<?= htmlspecialchars($item->getProductId()) ?>"><?= htmlspecialchars($item->getProductName()) /* */?></a></td>
                            <td><?= htmlspecialchars($item->getQuantity()) /* */?></td>
                            <td>$<?= number_format($item->getPriceAtPurchase(), 2) /* */?></td>
                            <td>$<?= number_format($item->getQuantity() * $item->getPriceAtPurchase(), 2) /* */?></td>
                        </tr>
                    <?php endforeach; /* */?>
                </tbody>
            </table>
        <?php else: /* */?>
            <div class="alert alert-warning mt-3">No items found for this order.</div>
        <?php endif; /* */?>
    <?php else: /* */?>
        <div class="alert alert-danger mt-4" role="alert">
            Order not found or invalid order ID.
        </div>
    <?php endif; /* */?>
</div>
<?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>